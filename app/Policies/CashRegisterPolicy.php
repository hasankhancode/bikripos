<?php

namespace App\Policies;

use App\Models\CashRegister;
use App\Models\User;

class CashRegisterPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager', 'cashier');
    }

    public function close(User $user, CashRegister $cashRegister): bool
    {
        return $user->tenant_id === $cashRegister->tenant_id
            && $cashRegister->status === 'open'
            && $user->hasRole('owner', 'manager', 'cashier');
    }
}
