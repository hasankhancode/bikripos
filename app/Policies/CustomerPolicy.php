<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->tenant_id === $customer->tenant_id
            && $user->hasRole('owner', 'manager');
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->tenant_id === $customer->tenant_id
            && $user->hasRole('owner', 'manager')
            && (float) $customer->due_balance <= 0;
    }

    public function collectDue(User $user, Customer $customer): bool
    {
        return $user->tenant_id === $customer->tenant_id
            && $user->hasRole('owner', 'manager', 'cashier', 'accountant');
    }
}
