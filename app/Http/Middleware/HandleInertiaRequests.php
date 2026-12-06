<?php

namespace App\Http\Middleware;

use App\Models\Announcement;
use App\Models\Branch;
use App\Services\PlanLimitService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $cookieLocale = $request->cookie('app_locale');
        $user = $request->user();
        $userLocale = $user?->locale;
        $locale = in_array($userLocale ?? $cookieLocale, ['en', 'bn'], true)
            ? ($userLocale ?? $cookieLocale)
            : 'en';

        $tenant = $user?->tenant;
        $branches = $user && $tenant
            ? Branch::query()
                ->where('is_active', true)
                ->orderByDesc('is_main')
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'is_main'])
            : collect();

        $sessionBranchId = $request->session()->get('active_branch_id');
        $activeBranch = $branches->firstWhere('id', $sessionBranchId)
            ?? $branches->firstWhere('id', $user?->default_branch_id)
            ?? $branches->first();

        $planLimits = app(PlanLimitService::class);
        $subscriptionStatus = null;
        if ($user && $tenant) {
            $hasActiveSub = $planLimits->hasActiveSubscription($tenant);
            $trialEnds = $tenant->trial_ends_at ? Carbon::parse($tenant->trial_ends_at) : null;
            $onTrial = ! $hasActiveSub && $trialEnds !== null && $trialEnds->isFuture();
            $activePlan = $planLimits->activePlanFor($tenant);

            $subscriptionStatus = [
                'has_access' => $planLimits->hasAccess($tenant),
                'on_trial' => $onTrial,
                'days_left' => $onTrial ? max(1, (int) now()->diffInDays($trialEnds, false) + 1) : 0,
                'plan_name' => $activePlan?->name,
            ];
        }

        $announcements = $user && ! $user->isSuperAdmin()
            ? Announcement::query()->currentlyActive()->latest('id')->limit(3)->get(['id', 'title', 'message', 'type'])
            : collect();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'locale' => $locale,
            'announcements' => $announcements,
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'email_verified_at' => $user->email_verified_at,
                ] : null,
                'tenant' => $tenant ? [
                    'id' => $tenant->id,
                    'name' => $tenant->name,
                    'currency' => $tenant->currency,
                    'currency_symbol' => $tenant->currency_symbol,
                    'tax_rate' => (float) $tenant->tax_rate,
                    'logo_url' => $tenant->logo_path ? Storage::disk('public')->url($tenant->logo_path) : null,
                    'trial_ends_at' => $tenant->trial_ends_at,
                ] : null,
                'subscription' => $subscriptionStatus,
                'branch' => $activeBranch ? [
                    'id' => $activeBranch->id,
                    'name' => $activeBranch->name,
                    'code' => $activeBranch->code,
                ] : null,
                'branches' => $branches->map(fn (Branch $b) => [
                    'id' => $b->id,
                    'name' => $b->name,
                    'code' => $b->code,
                ])->values(),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
