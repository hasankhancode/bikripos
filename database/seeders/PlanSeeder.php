<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'starter',
                'name' => 'Starter',
                'price_monthly' => 499,
                'price_yearly' => 4990,
                'max_branches' => 1,
                'max_users' => 3,
                'max_products' => 500,
                'is_active' => true,
            ],
            [
                'slug' => 'growth',
                'name' => 'Growth',
                'price_monthly' => 999,
                'price_yearly' => 9990,
                'max_branches' => 3,
                'max_users' => 10,
                'max_products' => 3000,
                'is_active' => true,
            ],
            [
                'slug' => 'enterprise',
                'name' => 'Enterprise',
                'price_monthly' => 2499,
                'price_yearly' => 24990,
                'max_branches' => 20,
                'max_users' => 50,
                'max_products' => 25000,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->firstOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
