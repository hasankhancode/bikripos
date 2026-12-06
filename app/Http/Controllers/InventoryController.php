<?php

namespace App\Http\Controllers;

use App\Http\Requests\Inventory\AdjustStockRequest;
use App\Models\Branch;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $search = trim((string) $request->query('search', ''));
        $branchId = (int) ($request->query('branch_id')
            ?: $request->session()->get('active_branch_id')
            ?: $user->default_branch_id
            ?: Branch::query()->value('id'));

        $variants = ProductVariant::query()
            ->with([
                'product:id,name,alert_quantity,unit_id',
                'product.unit:id,short_name',
                'branchStocks' => fn ($q) => $q->where('branch_id', $branchId),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $movements = StockMovement::query()
            ->where('branch_id', $branchId)
            ->with(['variant:id,name,product_id', 'variant.product:id,name', 'user:id,name'])
            ->latest('id')
            ->limit(15)
            ->get();

        return Inertia::render('inventory/Index', [
            'variants' => $variants,
            'movements' => $movements,
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'activeBranchId' => $branchId,
            'filters' => ['search' => $search],
            'canManage' => $user->hasRole('owner', 'manager'),
        ]);
    }

    public function adjust(AdjustStockRequest $request, StockService $stockService): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $validated = $request->validated();

        $stockService->adjust(
            tenantId: $user->tenant_id,
            branchId: (int) $validated['branch_id'],
            variantId: (int) $validated['product_variant_id'],
            mode: (string) $validated['type'],
            quantity: (float) $validated['quantity'],
            movementType: 'adjustment',
            note: $validated['note'] ?? null,
        );

        return back()->with('success', 'Stock updated.');
    }
}
