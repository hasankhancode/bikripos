<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Tenant;
use Inertia\Inertia;
use Inertia\Response;

class AdminReportController extends Controller
{
    public function index(): Response
    {
        $soon = now()->addDays(7);

        $expiringTrials = Tenant::query()
            ->where('is_active', true)
            ->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '<=', $soon)
            ->whereDoesntHave('subscriptions', fn ($q) => $q->where('status', 'active')->where('ends_at', '>=', now()))
            ->with('selectedPlan:id,name')
            ->orderBy('trial_ends_at')
            ->get(['id', 'name', 'phone', 'selected_plan_id', 'trial_ends_at']);

        $expiringSubscriptions = Subscription::withoutGlobalScopes()
            ->where('status', 'active')
            ->where('ends_at', '<=', $soon)
            ->with(['tenant:id,name,phone', 'plan:id,name'])
            ->orderBy('ends_at')
            ->get();

        $monthlyRevenue = Subscription::withoutGlobalScopes()
            ->where('status', 'active')
            ->whereNotNull('starts_at')
            ->selectRaw("DATE_FORMAT(starts_at, '%Y-%m') as month, COUNT(*) as count, SUM(amount) as total")
            ->groupBy('month')
            ->orderByDesc('month')
            ->limit(12)
            ->get();

        return Inertia::render('admin/Reports', [
            'expiringTrials' => $expiringTrials,
            'expiringSubscriptions' => $expiringSubscriptions,
            'monthlyRevenue' => $monthlyRevenue,
        ]);
    }
}
