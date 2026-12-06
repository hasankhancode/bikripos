<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SubscriptionController extends Controller
{
    public function index(Request $request): Response
    {
        $status = (string) $request->query('status', 'all');

        $subscriptions = Subscription::withoutGlobalScopes()
            ->with(['tenant:id,name,phone', 'plan:id,name'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/Subscriptions', [
            'subscriptions' => $subscriptions,
            'filters' => ['status' => $status],
        ]);
    }

    public function approve(Request $request, int $subscriptionId): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        DB::transaction(function () use ($subscriptionId, $user, $request): void {
            $sub = Subscription::withoutGlobalScopes()->lockForUpdate()->findOrFail($subscriptionId);
            if ($sub->status !== 'pending') {
                return;
            }

            $startsAt = now();
            $endsAt = $sub->billing_cycle === 'yearly' ? $startsAt->copy()->addYear() : $startsAt->copy()->addMonth();

            $sub->update([
                'status' => 'active',
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'approved_by' => $user->id,
            ]);

            Tenant::query()->whereKey($sub->tenant_id)->update(['is_active' => true]);

            AuditLogger::log(
                action: 'subscription.approved',
                auditable: $sub,
                tenantId: $sub->tenant_id,
                userId: $user->id,
                request: $request,
            );
        });

        return back()->with('success', 'Subscription approved.');
    }

    public function reject(Request $request, int $subscriptionId): RedirectResponse
    {
        $sub = Subscription::withoutGlobalScopes()->findOrFail($subscriptionId);
        if ($sub->status === 'pending') {
            $sub->update(['status' => 'cancelled']);

            AuditLogger::log(
                action: 'subscription.rejected',
                auditable: $sub,
                tenantId: $sub->tenant_id,
                userId: $request->user()?->id,
                request: $request,
            );
        }

        return back()->with('success', 'Subscription rejected.');
    }
}
