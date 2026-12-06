<?php

namespace App\Http\Controllers;

use App\Http\Requests\Purchase\StorePurchaseRequest;
use App\Models\Branch;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Services\AuditLogger;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PurchaseController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Purchase::class);

        $purchases = Purchase::query()
            ->with(['supplier:id,name', 'branch:id,name', 'user:id,name'])
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('purchases/Index', [
            'purchases' => $purchases,
            'canCreate' => $request->user()?->can('create', Purchase::class) ?? false,
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', Purchase::class);

        $variants = ProductVariant::query()
            ->where('is_active', true)
            ->with('product:id,name,unit_id', 'product.unit:id,short_name')
            ->orderBy('id')
            ->get(['id', 'product_id', 'name', 'barcode', 'cost_price']);

        return Inertia::render('purchases/Create', [
            'suppliers' => Supplier::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'company_name']),
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'variants' => $variants,
            'defaultBranchId' => $request->session()->get('active_branch_id') ?? $request->user()?->default_branch_id,
        ]);
    }

    public function store(StorePurchaseRequest $request, StockService $stockService): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $validated = $request->validated();

        DB::transaction(function () use ($validated, $user, $stockService, $request): void {
            $subtotal = 0.0;
            foreach ($validated['items'] as $item) {
                $subtotal += (float) $item['quantity'] * (float) $item['unit_cost'];
            }

            $discount = (float) $validated['discount_amount'];
            $tax = (float) $validated['tax_amount'];
            $total = max(0, $subtotal - $discount + $tax);
            $paid = min((float) $validated['paid_amount'], $total);
            $due = max(0, $total - $paid);
            $status = $due <= 0 ? 'received' : ($paid > 0 ? 'partial' : 'pending');

            $purchase = Purchase::query()->create([
                'branch_id' => (int) $validated['branch_id'],
                'supplier_id' => $validated['supplier_id'] ?? null,
                'user_id' => $user->id,
                'reference_no' => 'PO-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'status' => $status,
                'note' => $validated['note'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['quantity'];
                $cost = (float) $item['unit_cost'];
                $variantId = (int) $item['product_variant_id'];

                PurchaseItem::query()->create([
                    'purchase_id' => $purchase->id,
                    'product_variant_id' => $variantId,
                    'quantity' => $qty,
                    'unit_cost' => $cost,
                    'line_total' => $qty * $cost,
                ]);

                ProductVariant::query()->whereKey($variantId)->update(['cost_price' => $cost]);

                $stockService->adjust(
                    tenantId: $user->tenant_id,
                    branchId: (int) $validated['branch_id'],
                    variantId: $variantId,
                    mode: 'add',
                    quantity: $qty,
                    movementType: 'purchase',
                    referenceType: 'purchase',
                    referenceId: $purchase->id,
                    note: "Purchase {$purchase->reference_no}",
                );
            }

            if ($paid > 0) {
                Payment::query()->create([
                    'tenant_id' => $user->tenant_id,
                    'branch_id' => (int) $validated['branch_id'],
                    'user_id' => $user->id,
                    'payable_type' => 'purchase',
                    'payable_id' => $purchase->id,
                    'method' => $validated['payment_method'],
                    'amount' => $paid,
                    'paid_at' => now(),
                ]);
            }

            if ($due > 0 && ! empty($validated['supplier_id'])) {
                $supplier = Supplier::query()->lockForUpdate()->findOrFail((int) $validated['supplier_id']);
                $supplier->increment('due_balance', $due);
            }

            AuditLogger::log(
                action: 'purchase.created',
                auditable: $purchase,
                newValues: ['reference_no' => $purchase->reference_no, 'total' => $total, 'due' => $due],
                request: $request,
            );
        });

        return redirect()->route('purchases.index')->with('success', 'Purchase recorded and stock updated.');
    }
}
