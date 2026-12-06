<?php

namespace App\Http\Controllers;

use App\Http\Requests\Branch\StoreBranchRequest;
use App\Http\Requests\Branch\UpdateBranchRequest;
use App\Models\Branch;
use App\Services\AuditLogger;
use App\Services\PlanLimitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BranchController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Branch::class);

        $branches = Branch::query()
            ->orderByDesc('is_main')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'phone', 'address', 'is_main', 'is_active', 'created_at']);

        return Inertia::render('branches/Index', [
            'branches' => $branches,
            'canCreate' => $request->user()?->can('create', Branch::class) ?? false,
        ]);
    }

    public function store(StoreBranchRequest $request, PlanLimitService $planLimits): RedirectResponse
    {
        $tenant = $request->user()?->tenant;
        abort_unless($tenant !== null, 403);
        $planLimits->ensureCanAddBranch($tenant);

        $branch = Branch::query()->create($request->validated());

        AuditLogger::log(
            action: 'branch.created',
            auditable: $branch,
            newValues: $branch->only(['name', 'code', 'phone', 'is_active']),
            request: $request,
        );

        return back()->with('success', 'Branch created.');
    }

    public function update(UpdateBranchRequest $request, Branch $branch): RedirectResponse
    {
        $oldValues = $branch->only(['name', 'code', 'phone', 'address', 'is_active']);
        $branch->update($request->validated());

        AuditLogger::log(
            action: 'branch.updated',
            auditable: $branch,
            oldValues: $oldValues,
            newValues: $request->validated(),
            request: $request,
        );

        return back()->with('success', 'Branch updated.');
    }

    public function destroy(Request $request, Branch $branch): RedirectResponse
    {
        Gate::authorize('delete', $branch);

        $branch->delete();

        AuditLogger::log(
            action: 'branch.deleted',
            auditable: $branch,
            oldValues: $branch->only(['name', 'code']),
            request: $request,
        );

        return back()->with('success', 'Branch deleted.');
    }
}
