<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager', 'accountant');
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager');
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $user->tenant_id === $supplier->tenant_id
            && $user->hasRole('owner', 'manager');
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->tenant_id === $supplier->tenant_id
            && $user->hasRole('owner', 'manager')
            && (float) $supplier->due_balance <= 0;
    }

    public function pay(User $user, Supplier $supplier): bool
    {
        return $user->tenant_id === $supplier->tenant_id
            && $user->hasRole('owner', 'manager', 'accountant');
    }
}
