<?php

namespace App\Policies;

use App\Models\Purchase;
use App\Models\User;

class PurchasePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager', 'accountant');
    }

    public function view(User $user, Purchase $purchase): bool
    {
        return $user->tenant_id === $purchase->tenant_id
            && $user->hasRole('owner', 'manager', 'accountant');
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager');
    }
}
