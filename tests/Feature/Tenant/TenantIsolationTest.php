<?php

namespace Tests\Feature\Tenant;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    private function createTenantWithOwner(string $name): array
    {
        $tenant = Tenant::query()->create([
            'name' => $name,
            'slug' => str($name)->slug()->toString(),
            'is_active' => true,
            'trial_ends_at' => now()->addDays(7),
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

        return compact('tenant', 'branch', 'user');
    }

    public function test_tenant_user_cannot_view_or_void_another_tenants_sale(): void
    {
        $shopA = $this->createTenantWithOwner('Shop Alpha');
        $shopB = $this->createTenantWithOwner('Shop Beta');

        $saleB = Sale::withoutGlobalScopes()->create([
            'tenant_id' => $shopB['tenant']->id,
            'branch_id' => $shopB['branch']->id,
            'user_id' => $shopB['user']->id,
            'invoice_no' => 'INV-BETA-0001',
            'subtotal' => 500,
            'discount_type' => 'none',
            'discount_value' => 0,
            'discount_amount' => 0,
            'tax_amount' => 0,
            'total_amount' => 500,
            'paid_amount' => 500,
            'due_amount' => 0,
            'change_amount' => 0,
            'payment_status' => 'paid',
            'status' => 'completed',
            'sold_at' => now(),
        ]);

        $this->actingAs($shopA['user'])
            ->get("/sales/{$saleB->id}/receipt")
            ->assertNotFound();

        $this->actingAs($shopA['user'])
            ->post("/sales/{$saleB->id}/void")
            ->assertNotFound();
    }

    public function test_tenant_user_cannot_collect_due_from_another_tenants_customer(): void
    {
        $shopA = $this->createTenantWithOwner('Shop Alpha');
        $shopB = $this->createTenantWithOwner('Shop Beta');

        $customerB = Customer::withoutGlobalScopes()->create([
            'tenant_id' => $shopB['tenant']->id,
            'name' => 'Beta Customer',
            'phone' => '+8801712000111',
            'due_balance' => 1000,
            'is_active' => true,
        ]);

        $this->actingAs($shopA['user'])
            ->post("/customers/{$customerB->id}/collect-due", [
                'branch_id' => $shopA['branch']->id,
                'amount' => 200,
                'method' => 'cash',
            ])
            ->assertNotFound();

        $customerB->refresh();
        $this->assertEquals(1000, (float) $customerB->due_balance);
    }

    public function test_non_super_admin_cannot_access_admin_panel(): void
    {
        $shopA = $this->createTenantWithOwner('Shop Alpha');

        $this->actingAs($shopA['user'])
            ->get('/admin')
            ->assertForbidden();
    }
}
