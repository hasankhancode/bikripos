<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    public function __invoke(): Response
    {
        $tenants = Tenant::query()
            ->withCount(['branches', 'users'])
            ->latest('id')
            ->limit(50)
            ->get();

        $subscriptions = Subscription::withoutGlobalScopes()
            ->with(['tenant:id,name,phone', 'plan:id,name'])
            ->latest('id')
            ->limit(50)
            ->get();

        $plans = Plan::query()->orderBy('price_monthly')->get();

        $startMonth = now()->subMonths(5)->startOfMonth();
        $monthlyTotals = Subscription::withoutGlobalScopes()
            ->where('status', 'active')
            ->where('starts_at', '>=', $startMonth)
            ->selectRaw("DATE_FORMAT(starts_at, '%Y-%m') as month, SUM(amount) as total")
            ->groupBy('month')
            ->pluck('total', 'month');

        $revenueChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $key = $month->format('Y-m');
            $revenueChart[] = [
                'label' => $month->format('M Y'),
                'value' => round((float) ($monthlyTotals[$key] ?? 0), 2),
            ];
        }

        return Inertia::render('admin/Index', [
            'kpis' => [
                'totalTenants' => Tenant::query()->count(),
                'activeTenants' => Tenant::query()->where('is_active', true)->count(),
                'pendingSubscriptions' => Subscription::withoutGlobalScopes()->where('status', 'pending')->count(),
                'totalRevenue' => (float) Subscription::withoutGlobalScopes()->where('status', 'active')->sum('amount'),
            ],
            'revenueChart' => $revenueChart,
            'tenants' => $tenants,
            'subscriptions' => $subscriptions,
            'plans' => $plans,
        ]);
    }
}
