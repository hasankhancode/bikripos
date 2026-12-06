<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pos\StoreSaleRequest;
use App\Models\Branch;
use App\Models\CashRegister;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\AuditLogger;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PosController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('create', Sale::class);

        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $activeBranchId = (int) ($request->session()->get('active_branch_id')
            ?: $user->default_branch_id
            ?: Branch::query()->where('is_active', true)->value('id'));

        $variants = ProductVariant::query()
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->with([
                'product:id,category_id,unit_id,name,tax_rate,image_path',
                'product.unit:id,short_name,allow_decimal',
                'branchStocks' => fn ($q) => $q->where('branch_id', $activeBranchId),
            ])
            ->orderBy('id')
            ->get(['id', 'product_id', 'name', 'sku', 'barcode', 'selling_price']);

        return Inertia::render('pos/Index', [
            'variants' => $variants,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'customers' => Customer::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'phone', 'due_balance']),
            'activeBranchId' => $activeBranchId,
        ]);
    }

    public function store(StoreSaleRequest $request, StockService $stockService): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $validated = $request->validated();
        $tenant = $user->tenant;
        $defaultTaxRate = (float) ($tenant->tax_rate ?? 0);

        $variantIds = array_values(array_unique(array_column($validated['items'], 'product_variant_id')));
        $variants = ProductVariant::query()
            ->with('product:id,name,tax_rate')
            ->whereIn('id', $variantIds)
            ->get()
            ->keyBy('id');

        $subtotal = 0.0;
        $taxTotal = 0.0;
        $preparedItems = [];

        foreach ($validated['items'] as $row) {
            $variant = $variants->get((int) $row['product_variant_id']);
            if (! $variant || ! $variant->product) {
                continue;
            }

            $qty = (float) $row['quantity'];
            $unitPrice = (float) $variant->selling_price;
            $lineSubtotal = round($qty * $unitPrice, 2);
            $rate = (float) $variant->product->tax_rate > 0
                ? (float) $variant->product->tax_rate
                : $defaultTaxRate;
            $lineTax = round($lineSubtotal * ($rate / 100), 2);

            $subtotal += $lineSubtotal;
            $taxTotal += $lineTax;

            $label = $variant->name !== 'Default'
                ? "{$variant->product->name} ({$variant->name})"
                : $variant->product->name;

            $preparedItems[] = [
                'variant' => $variant,
                'product_name' => $label,
                'quantity' => $qty,
                'unit_cost' => (float) $variant->cost_price,
                'unit_price' => $unitPrice,
                'tax_amount' => $lineTax,
                'line_total' => $lineSubtotal + $lineTax,
            ];
        }

        $discountValue = (float) $validated['discount_value'];
        $discountAmount = $validated['discount_type'] === 'percent'
            ? round($subtotal * (min($discountValue, 100) / 100), 2)
            : min($discountValue, $subtotal);

        $totalAmount = max(0, round($subtotal - $discountAmount + $taxTotal, 2));
        $tendered = (float) $validated['paid_amount'];
        $appliedPaid = min($tendered, $totalAmount);
        $dueAmount = max(0, round($totalAmount - $appliedPaid, 2));
        $changeAmount = max(0, round($tendered - $totalAmount, 2));

        if ($dueAmount > 0 && empty($validated['customer_id'])) {
            throw ValidationException::withMessages([
                'customer_id' => 'Please select a customer for due sales.',
            ]);
        }

        $sale = DB::transaction(function () use (
            $validated,
            $user,
            $preparedItems,
            $subtotal,
            $discountAmount,
            $taxTotal,
            $totalAmount,
            $appliedPaid,
            $dueAmount,
            $changeAmount,
            $stockService,
            $request
        ): Sale {
            $paymentStatus = $dueAmount <= 0 ? 'paid' : ($appliedPaid > 0 ? 'partial' : 'due');
            $openRegisterId = CashRegister::query()
                ->where('branch_id', (int) $validated['branch_id'])
                ->where('status', 'open')
                ->value('id');

            $sale = Sale::query()->create([
                'branch_id' => (int) $validated['branch_id'],
                'cash_register_id' => $openRegisterId,
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => $user->id,
                'invoice_no' => 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'subtotal' => $subtotal,
                'discount_type' => $validated['discount_type'],
                'discount_value' => (float) $validated['discount_value'],
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxTotal,
                'total_amount' => $totalAmount,
                'paid_amount' => $appliedPaid,
                'due_amount' => $dueAmount,
                'change_amount' => $changeAmount,
                'payment_status' => $paymentStatus,
                'status' => 'completed',
                'note' => $validated['note'] ?? null,
                'sold_at' => now(),
            ]);

            foreach ($preparedItems as $item) {
                SaleItem::query()->create([
                    'sale_id' => $sale->id,
                    'product_variant_id' => $item['variant']->id,
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'unit_price' => $item['unit_price'],
                    'tax_amount' => $item['tax_amount'],
                    'line_total' => $item['line_total'],
                ]);

                $stockService->adjust(
                    tenantId: $user->tenant_id,
                    branchId: (int) $validated['branch_id'],
                    variantId: $item['variant']->id,
                    mode: 'subtract',
                    quantity: $item['quantity'],
                    movementType: 'sale',
                    referenceType: 'sale',
                    referenceId: $sale->id,
                    note: "Sale {$sale->invoice_no}",
                );
            }

            if ($appliedPaid > 0) {
                Payment::query()->create([
                    'tenant_id' => $user->tenant_id,
                    'branch_id' => (int) $validated['branch_id'],
                    'user_id' => $user->id,
                    'payable_type' => 'sale',
                    'payable_id' => $sale->id,
                    'method' => $validated['payment_method'],
                    'amount' => $appliedPaid,
                    'reference_no' => $validated['payment_reference'] ?? null,
                    'paid_at' => now(),
                ]);
            }

            if ($dueAmount > 0 && ! empty($validated['customer_id'])) {
                $customer = Customer::query()->lockForUpdate()->findOrFail((int) $validated['customer_id']);
                $customer->increment('due_balance', $dueAmount);
            }

            AuditLogger::log(
                action: 'sale.completed',
                auditable: $sale,
                newValues: ['invoice_no' => $sale->invoice_no, 'total' => $totalAmount, 'due' => $dueAmount],
                request: $request,
            );

            return $sale;
        });

        return redirect()->route('sales.receipt', $sale)->with('success', 'Sale completed.');
    }
}
