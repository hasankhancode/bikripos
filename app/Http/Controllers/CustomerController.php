<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customer\CollectCustomerDueRequest;
use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Payment;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Customer::class);

        $search = trim((string) $request->query('search', ''));
        $onlyDue = $request->boolean('only_due');

        $customers = Customer::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($onlyDue, fn ($q) => $q->where('due_balance', '>', 0))
            ->orderByDesc('due_balance')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('customers/Index', [
            'customers' => $customers,
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'only_due' => $onlyDue,
            ],
            'canManage' => $request->user()?->hasRole('owner', 'manager') ?? false,
        ]);
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::query()->create($request->validated());

        AuditLogger::log('customer.created', $customer, newValues: $customer->only(['name', 'phone']), request: $request);

        return back()->with('success', 'Customer added.');
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return back()->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        Gate::authorize('delete', $customer);
        $customer->delete();

        return back()->with('success', 'Customer deleted.');
    }

    public function collectDue(CollectCustomerDueRequest $request, Customer $customer): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $validated = $request->validated();

        DB::transaction(function () use ($customer, $validated, $user, $request): void {
            $locked = Customer::query()->lockForUpdate()->findOrFail($customer->id);
            $amount = min((float) $validated['amount'], (float) $locked->due_balance);

            $locked->decrement('due_balance', $amount);

            Payment::query()->create([
                'tenant_id' => $user->tenant_id,
                'branch_id' => (int) $validated['branch_id'],
                'user_id' => $user->id,
                'payable_type' => 'customer_due',
                'payable_id' => $locked->id,
                'method' => $validated['method'],
                'amount' => $amount,
                'reference_no' => $validated['reference_no'] ?? null,
                'paid_at' => now(),
                'note' => $validated['note'] ?? null,
            ]);

            AuditLogger::log(
                action: 'customer.due_collected',
                auditable: $locked,
                newValues: ['amount' => $amount, 'method' => $validated['method']],
                request: $request,
            );
        });

        return back()->with('success', 'Due payment collected.');
    }
}
