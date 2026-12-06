<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function view(User $user, Sale $sale): bool
    {
        return $user->tenant_id === $sale->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager', 'cashier');
    }

    public function void(User $user, Sale $sale): bool
    {
        return $user->tenant_id === $sale->tenant_id
            && $user->hasRole('owner', 'manager')
            && $sale->status === 'completed';
    }
}
