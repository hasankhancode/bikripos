<?php

namespace App\Http\Controllers;

use App\Http\Requests\Staff\StoreStaffRequest;
use App\Http\Requests\Staff\UpdateStaffRequest;
use App\Models\Branch;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\PlanLimitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class StaffController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', User::class);

        $tenantId = $request->user()?->tenant_id;

        $staff = User::query()
            ->where('tenant_id', $tenantId)
            ->with('defaultBranch:id,name')
            ->orderByRaw("CASE WHEN role = 'owner' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone', 'role', 'default_branch_id', 'is_active', 'created_at']);

        $branches = Branch::query()
            ->where('is_active', true)
            ->orderByDesc('is_main')
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('staff/Index', [
            'staff' => $staff,
            'branches' => $branches,
        ]);
    }

    public function store(StoreStaffRequest $request, PlanLimitService $planLimits): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant !== null, 403);
        $planLimits->ensureCanAddUser($user->tenant);
        $validated = $request->validated();

        $staff = User::query()->create([
            ...$validated,
            'tenant_id' => $user->tenant_id,
            'locale' => $user->tenant->locale ?? 'en',
        ]);

        AuditLogger::log(
            action: 'staff.created',
            auditable: $staff,
            newValues: $staff->only(['name', 'email', 'phone', 'role', 'default_branch_id', 'is_active']),
            request: $request,
        );

        return back()->with('success', 'Staff member added.');
    }

    public function update(UpdateStaffRequest $request, User $staff): RedirectResponse
    {
        $validated = $request->validated();
        $oldValues = $staff->only(['name', 'email', 'phone', 'role', 'default_branch_id', 'is_active']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $staff->update($validated);

        AuditLogger::log(
            action: 'staff.updated',
            auditable: $staff,
            oldValues: $oldValues,
            newValues: $staff->only(['name', 'email', 'phone', 'role', 'default_branch_id', 'is_active']),
            request: $request,
        );

        return back()->with('success', 'Staff member updated.');
    }

    public function destroy(Request $request, User $staff): RedirectResponse
    {
        Gate::authorize('delete', $staff);

        $oldValues = $staff->only(['name', 'email', 'role']);
        $staff->delete();

        AuditLogger::log(
            action: 'staff.deleted',
            auditable: $staff,
            oldValues: $oldValues,
            request: $request,
        );

        return back()->with('success', 'Staff member removed.');
    }
}
