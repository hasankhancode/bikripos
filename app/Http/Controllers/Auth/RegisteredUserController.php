<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterShopRequest;
use App\Models\Plan;
use App\Services\ShopSetupService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    public function create(Request $request): Response
    {
        $plans = Plan::query()->where('is_active', true)->orderBy('price_monthly')->get([
            'id', 'name', 'price_monthly', 'max_branches', 'max_users', 'max_products',
        ]);

        $requestedPlanId = $request->integer('plan');
        $selectedPlanId = $plans->firstWhere('id', $requestedPlanId)->id ?? $plans->first()?->id;

        return Inertia::render('auth/Register', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
            'plans' => $plans,
            'selectedPlan' => $selectedPlanId ? (string) $selectedPlanId : '',
        ]);
    }

    public function store(RegisterShopRequest $request, ShopSetupService $shopSetup): RedirectResponse
    {
        $user = $shopSetup->provision($request->validated());

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect(route('dashboard', absolute: false));
    }
}
