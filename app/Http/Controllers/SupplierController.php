<?php

namespace App\Http\Controllers;

use App\Http\Requests\Supplier\PaySupplierDueRequest;
use App\Http\Requests\Supplier\StoreSupplierRequest;
use App\Http\Requests\Supplier\UpdateSupplierRequest;
use App\Models\Branch;
use App\Models\Payment;
use App\Models\Supplier;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class SupplierController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Supplier::class);

        $search = trim((string) $request->query('search', ''));

        $suppliers = Supplier::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('suppliers/Index', [
            'suppliers' => $suppliers,
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'filters' => ['search' => $search],
            'canManage' => $request->user()?->can('create', Supplier::class) ?? false,
        ]);
    }

    public function store(StoreSupplierRequest $request): RedirectResponse
    {
        $supplier = Supplier::query()->create($request->validated());

        AuditLogger::log('supplier.created', $supplier, newValues: $supplier->only(['name', 'phone']), request: $request);

        return back()->with('success', 'Supplier added.');
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validated());

        return back()->with('success', 'Supplier updated.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        Gate::authorize('delete', $supplier);
        $supplier->delete();

        return back()->with('success', 'Supplier deleted.');
    }

    public function payDue(PaySupplierDueRequest $request, Supplier $supplier): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->tenant_id !== null, 403);

        $validated = $request->validated();

        DB::transaction(function () use ($supplier, $validated, $user, $request): void {
            $locked = Supplier::query()->lockForUpdate()->findOrFail($supplier->id);
            $amount = min((float) $validated['amount'], (float) $locked->due_balance);

            $locked->decrement('due_balance', $amount);

            Payment::query()->create([
                'tenant_id' => $user->tenant_id,
                'branch_id' => (int) $validated['branch_id'],
                'user_id' => $user->id,
                'payable_type' => 'supplier_due',
                'payable_id' => $locked->id,
                'method' => $validated['method'],
                'amount' => $amount,
                'reference_no' => $validated['reference_no'] ?? null,
                'paid_at' => now(),
                'note' => $validated['note'] ?? null,
            ]);

            AuditLogger::log(
                action: 'supplier.due_paid',
                auditable: $locked,
                newValues: ['amount' => $amount, 'method' => $validated['method']],
                request: $request,
            );
        });

        return back()->with('success', 'Supplier payment recorded.');
    }
}
