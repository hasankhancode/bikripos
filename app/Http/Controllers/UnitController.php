<?php

namespace App\Http\Controllers;

use App\Http\Requests\Catalog\StoreUnitRequest;
use App\Http\Requests\Catalog\UpdateUnitRequest;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class UnitController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Unit::class);

        $units = Unit::query()
            ->withCount('products')
            ->orderBy('name')
            ->get(['id', 'name', 'short_name', 'allow_decimal']);

        return Inertia::render('catalog/Units', [
            'units' => $units,
            'canManage' => $request->user()?->can('create', Unit::class) ?? false,
        ]);
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
        Unit::query()->create($request->validated());

        return back()->with('success', 'Unit created.');
    }

    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        $unit->update($request->validated());

        return back()->with('success', 'Unit updated.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        Gate::authorize('delete', $unit);
        $unit->delete();

        return back()->with('success', 'Unit deleted.');
    }
}
