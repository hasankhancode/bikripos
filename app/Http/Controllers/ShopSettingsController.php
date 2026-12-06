<?php

namespace App\Http\Controllers;

use App\Http\Requests\Shop\UpdateShopSettingsRequest;
use App\Services\AuditLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ShopSettingsController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user && $user->isOwner(), 403);

        $tenant = $user->tenant;
        abort_unless($tenant !== null, 404);

        return Inertia::render('shop/Settings', [
            'tenant' => [
                'id' => $tenant->id,
                'name' => $tenant->name,
                'business_type' => $tenant->business_type,
                'phone' => $tenant->phone,
                'email' => $tenant->email,
                'address' => $tenant->address,
                'tax_rate' => (string) $tenant->tax_rate,
                'locale' => $tenant->locale,
                'currency_symbol' => $tenant->currency_symbol,
                'logo_url' => $tenant->logo_path ? Storage::disk('public')->url($tenant->logo_path) : null,
            ],
        ]);
    }

    public function update(UpdateShopSettingsRequest $request, ImageUploadService $images): RedirectResponse
    {
        $user = $request->user();
        $tenant = $user?->tenant;
        abort_unless($tenant !== null, 404);

        $oldValues = $tenant->only(['name', 'business_type', 'phone', 'email', 'address', 'tax_rate', 'locale', 'logo_path']);
        $validated = $request->validated();
        unset($validated['logo']);

        $validated['logo_path'] = $images->replace(
            file: $request->file('logo'),
            tenantId: $tenant->id,
            folder: 'logo',
            oldPath: $tenant->logo_path,
        );

        $tenant->update($validated);

        AuditLogger::log(
            action: 'shop.updated',
            auditable: $tenant,
            oldValues: $oldValues,
            newValues: $validated,
            tenantId: $tenant->id,
            userId: $user->id,
            request: $request,
        );

        return back()->with('success', 'Shop settings updated.');
    }
}
