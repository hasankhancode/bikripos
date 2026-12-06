<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OverrideTenantPlanRequest;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class TenantController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));

        $tenants = Tenant::query()
            ->withCount(['branches', 'users'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/Tenants', [
            'tenants' => $tenants,
            'filters' => ['search' => $search],
        ]);
    }

    public function show(Tenant $tenant): Response
    {
        $tenant->load(['selectedPlan:id,name', 'branches:id,tenant_id,name,code,is_main,is_active']);

        return Inertia::render('admin/TenantShow', [
            'tenant' => $tenant,
            'stats' => [
                'branchesCount' => $tenant->branches()->count(),
                'usersCount' => $tenant->users()->count(),
                'productsCount' => Product::withoutGlobalScopes()->where('tenant_id', $tenant->id)->count(),
                'salesCount' => Sale::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('status', 'completed')->count(),
                'salesTotal' => (float) Sale::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('status', 'completed')->sum('total_amount'),
            ],
            'subscriptions' => Subscription::withoutGlobalScopes()
                ->where('tenant_id', $tenant->id)
                ->with('plan:id,name')
                ->latest('id')
                ->get(),
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_monthly')->get(['id', 'name', 'price_monthly', 'price_yearly']),
        ]);
    }

    public function overridePlan(OverrideTenantPlanRequest $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validated();
        $admin = $request->user();

        if ($validated['mode'] === 'extend_trial') {
            $days = (int) $validated['trial_days'];
            $currentTrial = $tenant->trial_ends_at ? Carbon::parse($tenant->trial_ends_at) : null;
            $base = $currentTrial && $currentTrial->isFuture() ? $currentTrial : now();
            $tenant->update(['trial_ends_at' => $base->copy()->addDays($days)]);

            AuditLogger::log(
                action: 'admin.trial_extended',
                auditable: $tenant,
                newValues: ['days' => $days, 'trial_ends_at' => $tenant->trial_ends_at],
                tenantId: $tenant->id,
                userId: $admin?->id,
                request: $request,
            );

            return back()->with('success', "Trial extended by {$days} days.");
        }

        $plan = Plan::query()->findOrFail((int) $validated['plan_id']);
        $cycle = (string) $validated['billing_cycle'];
        $startsAt = now();
        $endsAt = $cycle === 'yearly' ? $startsAt->copy()->addYear() : $startsAt->copy()->addMonth();

        DB::transaction(function () use ($tenant, $plan, $cycle, $startsAt, $endsAt, $admin, $request): void {
            $sub = Subscription::withoutGlobalScopes()->create([
                'tenant_id' => $tenant->id,
                'plan_id' => $plan->id,
                'billing_cycle' => $cycle,
                'amount' => 0,
                'payment_method' => 'admin_override',
                'transaction_ref' => 'ADMIN-'.strtoupper(substr(md5((string) now()->timestamp), 0, 6)),
                'status' => 'active',
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'approved_by' => $admin?->id,
            ]);

            $tenant->update([
                'selected_plan_id' => $plan->id,
                'is_active' => true,
            ]);

            AuditLogger::log(
                action: 'admin.plan_assigned',
                auditable: $sub,
                newValues: ['plan' => $plan->name, 'cycle' => $cycle],
                tenantId: $tenant->id,
                userId: $admin?->id,
                request: $request,
            );
        });

        return back()->with('success', "Plan {$plan->name} activated for {$tenant->name}.");
    }

    public function toggleActive(Request $request, Tenant $tenant): RedirectResponse
    {
        $next = ! $tenant->is_active;
        $tenant->update(['is_active' => $next]);

        AuditLogger::log(
            action: $next ? 'admin.tenant_activated' : 'admin.tenant_suspended',
            auditable: $tenant,
            tenantId: $tenant->id,
            userId: $request->user()?->id,
            request: $request,
        );

        return back()->with('success', $next ? 'Shop activated.' : 'Shop suspended.');
    }
}
