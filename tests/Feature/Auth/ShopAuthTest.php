<?php

namespace Tests\Feature\Auth;

use App\Models\Branch;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_registration_creates_tenant_main_branch_and_owner(): void
    {
        $plan = Plan::query()->create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_monthly' => 499,
            'price_yearly' => 4990,
            'max_branches' => 1,
            'max_users' => 3,
            'max_products' => 500,
            'is_active' => true,
        ]);

        $response = $this->post('/register', [
            'shop_name' => 'Dhaka Mart',
            'name' => 'Hasan Mahmud',
            'phone' => '01712345678',
            'email' => 'owner@dhakamart.com',
            'plan_id' => $plan->id,
            'password' => 'StrongPass#123',
            'password_confirmation' => 'StrongPass#123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'owner@dhakamart.com')->firstOrFail();
        $this->assertSame('+8801712345678', $user->phone);
        $this->assertSame('owner', $user->role);
        $this->assertNotNull($user->tenant_id);
        $this->assertNotNull($user->default_branch_id);

        $tenant = Tenant::query()->findOrFail($user->tenant_id);
        $this->assertSame('Dhaka Mart', $tenant->name);
        $this->assertSame('BDT', $tenant->currency);
        $this->assertSame($plan->id, $tenant->selected_plan_id);
        $this->assertNotNull($tenant->trial_ends_at);

        $branch = Branch::withoutGlobalScopes()->findOrFail($user->default_branch_id);
        $this->assertTrue($branch->is_main);
        $this->assertSame('MAIN', $branch->code);
    }

    public function test_user_can_login_with_bd_phone_number(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Test Shop',
            'slug' => 'test-shop',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'phone' => '+8801812345678',
            'email' => 'cashier@testshop.com',
            'role' => 'cashier',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => '01812345678',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_suspended_tenant_user_cannot_login(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Suspended Shop',
            'slug' => 'suspended-shop',
            'is_active' => false,
        ]);

        User::factory()->create([
            'tenant_id' => $tenant->id,
            'phone' => '+8801912345678',
            'email' => 'blocked@testshop.com',
            'is_active' => true,
        ]);

        $this->post('/login', [
            'email' => 'blocked@testshop.com',
            'password' => 'password',
        ]);

        $this->assertGuest();
    }
}
