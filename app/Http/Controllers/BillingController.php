<?php

namespace App\Http\Controllers;

use App\Http\Requests\Billing\RequestSubscriptionRequest;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\AuditLogger;
use App\Services\PlanLimitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BillingController extends Controller
{
    public function index(Request $request, PlanLimitService $planLimits): Response
    {
        $user = $request->user();
        abort_unless($user !== null && $user->isOwner(), 403);

        $tenant = $user->tenant;
        abort_unless($tenant !== null, 404);

        return Inertia::render('billing/Index', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_monthly')->get(),
            'activePlan' => $planLimits->activePlanFor($tenant),
            'trialEndsAt' => $tenant->trial_ends_at,
            'subscriptions' => Subscription::query()
                ->with('plan:id,name')
                ->latest('id')
                ->limit(15)
                ->get(),
        ]);
    }

    public function subscribe(RequestSubscriptionRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $validated = $request->validated();
        $plan = Plan::query()->findOrFail((int) $validated['plan_id']);
        $amount = $validated['billing_cycle'] === 'yearly'
            ? (float) $plan->price_yearly
            : (float) $plan->price_monthly;

        $subscription = Subscription::query()->create([
            'tenant_id' => $user->tenant_id,
            'plan_id' => $plan->id,
            'billing_cycle' => $validated['billing_cycle'],
            'amount' => $amount,
            'payment_method' => $validated['payment_method'],
            'transaction_ref' => $validated['transaction_ref'],
            'status' => 'pending',
        ]);

        AuditLogger::log(
            action: 'subscription.requested',
            auditable: $subscription,
            newValues: ['plan' => $plan->name, 'amount' => $amount, 'method' => $validated['payment_method']],
            request: $request,
        );

        return back()->with('success', 'Subscription payment submitted for approval.');
    }
}
