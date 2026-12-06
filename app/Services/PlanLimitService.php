<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class PlanLimitService
{
    public function hasActiveSubscription(Tenant $tenant): bool
    {
        return Subscription::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->where('ends_at', '>=', now())
            ->exists();
    }

    public function hasAccess(Tenant $tenant): bool
    {
        if ($this->hasActiveSubscription($tenant)) {
            return true;
        }

        return $tenant->trial_ends_at !== null && Carbon::parse($tenant->trial_ends_at)->isFuture();
    }

    public function activePlanFor(Tenant $tenant): ?Plan
    {
        $sub = Subscription::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->where('ends_at', '>=', now())
            ->with('plan')
            ->latest('ends_at')
            ->first();

        if ($sub?->plan) {
            return $sub->plan;
        }

        if ($tenant->trial_ends_at && Carbon::parse($tenant->trial_ends_at)->isFuture()) {
            return $tenant->selectedPlan ?? Plan::query()->where('slug', 'starter')->first();
        }

        return null;
    }

    public function ensureCanAddBranch(Tenant $tenant): void
    {
        $plan = $this->activePlanFor($tenant);
        if (! $plan) {
            throw ValidationException::withMessages(['name' => 'Your subscription or trial has expired. Please renew under Billing.']);
        }

        $count = Branch::withoutGlobalScopes()->where('tenant_id', $tenant->id)->whereNull('deleted_at')->count();
        if ($count >= $plan->max_branches) {
            throw ValidationException::withMessages(['name' => "Branch limit ({$plan->max_branches}) reached for your {$plan->name} plan."]);
        }
    }

    public function ensureCanAddUser(Tenant $tenant): void
    {
        $plan = $this->activePlanFor($tenant);
        if (! $plan) {
            throw ValidationException::withMessages(['name' => 'Your subscription or trial has expired. Please renew under Billing.']);
        }

        $count = User::query()->where('tenant_id', $tenant->id)->count();
        if ($count >= $plan->max_users) {
            throw ValidationException::withMessages(['name' => "Staff limit ({$plan->max_users}) reached for your {$plan->name} plan."]);
        }
    }

    public function ensureCanAddProduct(Tenant $tenant): void
    {
        $plan = $this->activePlanFor($tenant);
        if (! $plan) {
            throw ValidationException::withMessages(['name' => 'Your subscription or trial has expired. Please renew under Billing.']);
        }

        $count = Product::withoutGlobalScopes()->where('tenant_id', $tenant->id)->whereNull('deleted_at')->count();
        if ($count >= $plan->max_products) {
            throw ValidationException::withMessages(['name' => "Product limit ({$plan->max_products}) reached for your {$plan->name} plan."]);
        }
    }
}
