<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Welcome', [
            'plans' => Plan::query()
                ->where('is_active', true)
                ->orderBy('price_monthly')
                ->get([
                    'id',
                    'name',
                    'slug',
                    'price_monthly',
                    'price_yearly',
                    'max_branches',
                    'max_users',
                    'max_products',
                    'features',
                ]),
        ]);
    }
}
