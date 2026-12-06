<?php

namespace App\Policies;

use App\Models\User;

class StaffPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager');
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager');
    }

    public function update(User $user, User $staff): bool
    {
        if ($user->tenant_id !== $staff->tenant_id || $staff->isSuperAdmin()) {
            return false;
        }

        if ($staff->isOwner() && ! $user->isOwner()) {
            return false;
        }

        return $user->hasRole('owner', 'manager');
    }

    public function delete(User $user, User $staff): bool
    {
        return $user->tenant_id === $staff->tenant_id
            && $user->isOwner()
            && $user->id !== $staff->id
            && ! $staff->isOwner();
    }
}
