<?php

namespace App\Http\Middleware;

use App\Services\PlanLimitService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveSubscription
{
    public function __construct(
        private readonly PlanLimitService $planLimits,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->isSuperAdmin()) {
            return $next($request);
        }

        if ($request->routeIs('billing.*', 'locale.update')) {
            return $next($request);
        }

        $tenant = $user->tenant;
        if (! $tenant || ! $this->planLimits->hasAccess($tenant)) {
            return redirect()->route('billing.index')
                ->with('error', 'Your 7-day free trial has ended. Please select and pay for a plan to continue.');
        }

        return $next($request);
    }
}
