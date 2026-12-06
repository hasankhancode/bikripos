<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager', 'accountant');
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager', 'accountant');
    }

    public function update(User $user, Expense $expense): bool
    {
        return $user->tenant_id === $expense->tenant_id
            && $user->hasRole('owner', 'manager');
    }

    public function delete(User $user, Expense $expense): bool
    {
        return $this->update($user, $expense);
    }
}
