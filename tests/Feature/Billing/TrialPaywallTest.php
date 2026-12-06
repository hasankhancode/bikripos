<?php

namespace Tests\Feature\Billing;

use App\Models\Branch;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrialPaywallTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_trial_without_active_subscription_redirects_to_billing(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Expired Shop',
            'slug' => 'expired-shop',
            'is_active' => true,
            'trial_ends_at' => now()->subDay(),
        ]);

        $branch = Branch::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Main',
            'code' => 'MAIN',
            'is_main' => true,
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'default_branch_id' => $branch->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect('/billing');

        $this->actingAs($user)
            ->get('/pos')
            ->assertRedirect('/billing');

        $this->actingAs($user)
            ->get('/billing')
            ->assertOk();
    }

    public function test_active_trial_allows_dashboard_and_pos_access(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Trial Shop',
            'slug' => 'trial-shop',
            'is_active' => true,
            'trial_ends_at' => now()->addDays(5),
        ]);

        $branch = Branch::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Main',
            'code' => 'MAIN',
            'is_main' => true,
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'default_branch_id' => $branch->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_super_admin_approval_activates_subscription_and_unlocks_access(): void
    {
        $plan = Plan::query()->create([
            'name' => 'Growth',
            'slug' => 'growth',
            'price_monthly' => 999,
            'price_yearly' => 9990,
            'max_branches' => 3,
            'max_users' => 10,
            'max_products' => 3000,
            'is_active' => true,
        ]);

        $tenant = Tenant::query()->create([
            'name' => 'Pending Shop',
            'slug' => 'pending-shop',
            'selected_plan_id' => $plan->id,
            'is_active' => true,
            'trial_ends_at' => now()->subDays(2),
        ]);

        $branch = Branch::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Main',
            'code' => 'MAIN',
            'is_main' => true,
            'is_active' => true,
        ]);

        $owner = User::factory()->create([
            'tenant_id' => $tenant->id,
            'default_branch_id' => $branch->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $superAdmin = User::factory()->create([
            'tenant_id' => null,
            'default_branch_id' => null,
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $subscription = Subscription::query()->create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'billing_cycle' => 'monthly',
            'amount' => 999,
            'payment_method' => 'bkash',
            'transaction_id' => 'BKASH123456',
            'status' => 'pending',
        ]);

        $this->actingAs($superAdmin)
            ->post("/admin/subscriptions/{$subscription->id}/approve")
            ->assertRedirect();

        $subscription->refresh();
        $this->assertSame('active', $subscription->status);

        $this->actingAs($owner)
            ->get('/dashboard')
            ->assertOk();
    }
}
