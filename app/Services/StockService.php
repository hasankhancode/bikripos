<?php

namespace App\Services;

use App\Models\BranchStock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function adjust(
        int $tenantId,
        int $branchId,
        int $variantId,
        string $mode,
        float $quantity,
        string $movementType = 'adjustment',
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $note = null,
    ): BranchStock {
        return DB::transaction(function () use (
            $tenantId,
            $branchId,
            $variantId,
            $mode,
            $quantity,
            $movementType,
            $referenceType,
            $referenceId,
            $note
        ): BranchStock {
            $stock = BranchStock::query()
                ->where('branch_id', $branchId)
                ->where('product_variant_id', $variantId)
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                $stock = BranchStock::query()->create([
                    'tenant_id' => $tenantId,
                    'branch_id' => $branchId,
                    'product_variant_id' => $variantId,
                    'quantity' => 0,
                ]);
            }

            $before = (float) $stock->quantity;
            $after = match ($mode) {
                'add' => $before + $quantity,
                'subtract' => max(0, $before - $quantity),
                'set' => max(0, $quantity),
                default => $before,
            };

            $delta = $after - $before;

            $stock->update(['quantity' => $after]);

            if ($delta !== 0.0 || $movementType === 'opening') {
                StockMovement::query()->create([
                    'tenant_id' => $tenantId,
                    'branch_id' => $branchId,
                    'product_variant_id' => $variantId,
                    'user_id' => Auth::id(),
                    'type' => $movementType,
                    'quantity_change' => $delta,
                    'quantity_after' => $after,
                    'reference_type' => $referenceType,
                    'reference_id' => $referenceId,
                    'note' => $note,
                ]);
            }

            return $stock;
        });
    }
}
