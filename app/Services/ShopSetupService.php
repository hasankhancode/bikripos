<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopSetupService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function provision(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $tenant = $this->createTenant($data);
            $branch = $this->createMainBranch($tenant, $data['phone']);
            $user = $this->createOwner($tenant, $branch, $data);

            $this->seedTenantDefaults($tenant->id);

            AuditLogger::log(
                action: 'shop.registered',
                auditable: $tenant,
                newValues: ['tenant_id' => $tenant->id, 'branch_id' => $branch->id],
                tenantId: $tenant->id,
                userId: $user->id,
            );

            return $user;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createTenant(array $data): Tenant
    {
        $baseSlug = Str::slug((string) $data['shop_name']) ?: 'shop';
        $cookieLocale = request()->cookie('app_locale');
        $locale = in_array($cookieLocale, ['en', 'bn'], true) ? $cookieLocale : 'en';

        return Tenant::query()->create([
            'name' => trim((string) $data['shop_name']),
            'slug' => $baseSlug.'-'.Str::lower(Str::random(5)),
            'business_type' => 'retail',
            'selected_plan_id' => (int) $data['plan_id'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'currency' => 'BDT',
            'currency_symbol' => '৳',
            'locale' => $locale,
            'is_active' => true,
            'trial_ends_at' => now()->addDays(7),
        ]);
    }

    private function createMainBranch(Tenant $tenant, string $phone): Branch
    {
        return Branch::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Main Branch',
            'code' => 'MAIN',
            'phone' => $phone,
            'is_main' => true,
            'is_active' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createOwner(Tenant $tenant, Branch $branch, array $data): User
    {
        return User::query()->create([
            'tenant_id' => $tenant->id,
            'default_branch_id' => $branch->id,
            'name' => trim((string) $data['name']),
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'role' => 'owner',
            'locale' => $tenant->locale,
            'is_active' => true,
        ]);
    }

    private function seedTenantDefaults(int $tenantId): void
    {
        $now = now();

        DB::table('units')->insert([
            ['tenant_id' => $tenantId, 'name' => 'Piece', 'short_name' => 'pcs', 'allow_decimal' => false, 'created_at' => $now, 'updated_at' => $now],
            ['tenant_id' => $tenantId, 'name' => 'Kilogram', 'short_name' => 'kg', 'allow_decimal' => true, 'created_at' => $now, 'updated_at' => $now],
            ['tenant_id' => $tenantId, 'name' => 'Litre', 'short_name' => 'L', 'allow_decimal' => true, 'created_at' => $now, 'updated_at' => $now],
            ['tenant_id' => $tenantId, 'name' => 'Box', 'short_name' => 'box', 'allow_decimal' => false, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('expense_categories')->insert([
            ['tenant_id' => $tenantId, 'name' => 'Shop Rent', 'created_at' => $now, 'updated_at' => $now],
            ['tenant_id' => $tenantId, 'name' => 'Electricity & Utilities', 'created_at' => $now, 'updated_at' => $now],
            ['tenant_id' => $tenantId, 'name' => 'Staff Salary', 'created_at' => $now, 'updated_at' => $now],
            ['tenant_id' => $tenantId, 'name' => 'Transport & Delivery', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
