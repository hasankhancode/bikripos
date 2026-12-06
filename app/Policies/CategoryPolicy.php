<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null && $user->hasRole('owner', 'manager');
    }

    public function update(User $user, Category $category): bool
    {
        return $user->tenant_id === $category->tenant_id
            && $user->hasRole('owner', 'manager');
    }

    public function delete(User $user, Category $category): bool
    {
        return $this->update($user, $category);
    }
}
