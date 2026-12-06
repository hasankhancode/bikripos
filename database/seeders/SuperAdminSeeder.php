<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'superadmin@bikripos.com'],
            [
                'tenant_id' => null,
                'default_branch_id' => null,
                'name' => 'Super Admin',
                'phone' => '+8801700000000',
                'password' => 'SuperAdmin#2026',
                'role' => 'super_admin',
                'locale' => 'en',
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );
    }
}
