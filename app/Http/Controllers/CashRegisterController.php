<?php

namespace App\Http\Controllers;

use App\Http\Requests\Register\CloseRegisterRequest;
use App\Http\Requests\Register\OpenRegisterRequest;
use App\Models\Branch;
use App\Models\CashRegister;
use App\Models\Expense;
use App\Models\Payment;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CashRegisterController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', CashRegister::class);

        $user = $request->user();
        abort_unless($user !== null, 403);

        $branchId = (int) ($request->session()->get('active_branch_id')
            ?: $user->default_branch_id
            ?: Branch::query()->value('id'));

        $openRegister = CashRegister::query()
            ->where('branch_id', $branchId)
            ->where('status', 'open')
            ->with(['branch:id,name', 'user:id,name'])
            ->latest('id')
            ->first();

        $liveExpectedCash = $openRegister ? $this->calculateExpectedCash($openRegister) : null;

        $history = CashRegister::query()
            ->where('branch_id', $branchId)
            ->with(['branch:id,name', 'user:id,name'])
            ->latest('id')
            ->limit(20)
            ->get();

        return Inertia::render('registers/Index', [
            'openRegister' => $openRegister,
            'liveExpectedCash' => $liveExpectedCash,
            'history' => $history,
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'activeBranchId' => $branchId,
        ]);
    }

    public function open(OpenRegisterRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        $validated = $request->validated();

        $exists = CashRegister::query()
            ->where('branch_id', (int) $validated['branch_id'])
            ->where('status', 'open')
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'branch_id' => 'This branch already has an open cash register.',
            ]);
        }

        $register = CashRegister::query()->create([
            'branch_id' => (int) $validated['branch_id'],
            'user_id' => $user->id,
            'opening_cash' => $validated['opening_cash'],
            'status' => 'open',
            'opened_at' => now(),
            'note' => $validated['note'] ?? null,
        ]);

        AuditLogger::log('register.opened', $register, newValues: ['opening_cash' => $register->opening_cash], request: $request);

        return back()->with('success', 'Cash register opened.');
    }

    public function close(CloseRegisterRequest $request, CashRegister $register): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($register, $validated, $request): void {
            $locked = CashRegister::query()->lockForUpdate()->findOrFail($register->id);
            if ($locked->status !== 'open') {
                return;
            }

            $expected = $this->calculateExpectedCash($locked);

            $locked->update([
                'closing_cash' => $validated['closing_cash'],
                'expected_cash' => $expected,
                'status' => 'closed',
                'closed_at' => now(),
                'note' => $validated['note'] ?? $locked->note,
            ]);

            AuditLogger::log(
                action: 'register.closed',
                auditable: $locked,
                newValues: ['expected_cash' => $expected, 'closing_cash' => $validated['closing_cash']],
                request: $request,
            );
        });

        return back()->with('success', 'Cash register closed.');
    }

    private function calculateExpectedCash(CashRegister $register): float
    {
        $cashIn = (float) Payment::query()
            ->where('branch_id', $register->branch_id)
            ->where('method', 'cash')
            ->whereIn('payable_type', ['sale', 'customer_due'])
            ->where('paid_at', '>=', $register->opened_at)
            ->sum('amount');

        $cashOut = (float) Expense::query()
            ->where('branch_id', $register->branch_id)
            ->where('payment_method', 'cash')
            ->where('created_at', '>=', $register->opened_at)
            ->sum('amount');

        return round((float) $register->opening_cash + $cashIn - $cashOut, 2);
    }
}
