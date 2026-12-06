<?php

namespace App\Http\Controllers;

use App\Http\Requests\Catalog\StoreBrandRequest;
use App\Http\Requests\Catalog\UpdateBrandRequest;
use App\Models\Brand;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BrandController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Brand::class);

        $brands = Brand::query()
            ->withCount('products')
            ->orderBy('name')
            ->get(['id', 'name', 'logo_path', 'is_active']);

        return Inertia::render('catalog/Brands', [
            'brands' => $brands,
            'canManage' => $request->user()?->can('create', Brand::class) ?? false,
        ]);
    }

    public function store(StoreBrandRequest $request, ImageUploadService $images): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $validated = $request->validated();
        unset($validated['logo']);

        $validated['logo_path'] = $images->replace(
            file: $request->file('logo'),
            tenantId: $user->tenant_id,
            folder: 'brands',
        );

        Brand::query()->create($validated);

        return back()->with('success', 'Brand created.');
    }

    public function update(UpdateBrandRequest $request, Brand $brand, ImageUploadService $images): RedirectResponse
    {
        $validated = $request->validated();
        unset($validated['logo']);

        $validated['logo_path'] = $images->replace(
            file: $request->file('logo'),
            tenantId: $brand->tenant_id,
            folder: 'brands',
            oldPath: $brand->logo_path,
        );

        $brand->update($validated);

        return back()->with('success', 'Brand updated.');
    }

    public function destroy(Brand $brand, ImageUploadService $images): RedirectResponse
    {
        Gate::authorize('delete', $brand);
        $images->delete($brand->logo_path);
        $brand->delete();

        return back()->with('success', 'Brand deleted.');
    }
}
