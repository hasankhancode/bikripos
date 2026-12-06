<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Sale;
use App\Services\AuditLogger;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SaleController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Sale::class);

        $search = trim((string) $request->query('search', ''));

        $sales = Sale::query()
            ->with(['customer:id,name', 'branch:id,name', 'user:id,name'])
            ->when($search !== '', fn ($q) => $q->where('invoice_no', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('sales/Index', [
            'sales' => $sales,
            'filters' => ['search' => $search],
            'canVoid' => $request->user()?->hasRole('owner', 'manager') ?? false,
        ]);
    }

    public function receipt(Request $request, Sale $sale): Response
    {
        Gate::authorize('view', $sale);

        $sale->load(['items', 'customer:id,name,phone', 'branch:id,name,phone,address', 'user:id,name']);
        $tenant = $request->user()?->tenant;

        return Inertia::render('sales/Receipt', [
            'sale' => $sale,
            'shop' => $tenant ? [
                'name' => $tenant->name,
                'phone' => $tenant->phone,
                'address' => $tenant->address,
                'logo_url' => $tenant->logo_path ? Storage::disk('public')->url($tenant->logo_path) : null,
            ] : null,
        ]);
    }

    public function void(Request $request, Sale $sale, StockService $stockService): RedirectResponse
    {
        Gate::authorize('void', $sale);

        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        DB::transaction(function () use ($sale, $user, $stockService, $request): void {
            $locked = Sale::query()->with('items')->lockForUpdate()->findOrFail($sale->id);

            if ($locked->status !== 'completed') {
                return;
            }

            foreach ($locked->items as $item) {
                $stockService->adjust(
                    tenantId: $user->tenant_id,
                    branchId: $locked->branch_id,
                    variantId: $item->product_variant_id,
                    mode: 'add',
                    quantity: (float) $item->quantity,
                    movementType: 'return',
                    referenceType: 'sale',
                    referenceId: $locked->id,
                    note: "Void {$locked->invoice_no}",
                );
            }

            if ((float) $locked->due_amount > 0 && $locked->customer_id) {
                $customer = Customer::query()->lockForUpdate()->find($locked->customer_id);
                if ($customer) {
                    $decrement = min((float) $locked->due_amount, (float) $customer->due_balance);
                    if ($decrement > 0) {
                        $customer->decrement('due_balance', $decrement);
                    }
                }
            }

            $locked->update(['status' => 'voided']);

            AuditLogger::log('sale.voided', $locked, oldValues: ['status' => 'completed'], newValues: ['status' => 'voided'], request: $request);
        });

        return back()->with('success', 'Sale voided and stock restored.');
    }
}
