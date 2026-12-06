<?php

namespace App\Http\Controllers;

use App\Http\Requests\Expense\StoreExpenseCategoryRequest;
use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Http\Requests\Expense\UpdateExpenseRequest;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Expense::class);

        $branchId = $request->query('branch_id');
        $date = $request->query('date');

        $expenses = Expense::query()
            ->with(['branch:id,name', 'category:id,name', 'user:id,name'])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($date, fn ($q) => $q->whereDate('expense_date', $date))
            ->latest('expense_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('expenses/Index', [
            'expenses' => $expenses,
            'categories' => ExpenseCategory::query()->orderBy('name')->get(['id', 'name']),
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'defaultBranchId' => $request->session()->get('active_branch_id') ?? $request->user()?->default_branch_id,
            'filters' => [
                'branch_id' => $branchId ? (string) $branchId : '',
                'date' => $date ? (string) $date : '',
            ],
            'canManage' => $request->user()?->hasRole('owner', 'manager') ?? false,
        ]);
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        $expense = Expense::query()->create([
            ...$request->validated(),
            'user_id' => $user->id,
        ]);

        AuditLogger::log('expense.created', $expense, newValues: $expense->only(['title', 'amount']), request: $request);

        return back()->with('success', 'Expense recorded.');
    }

    public function update(UpdateExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $expense->update($request->validated());

        return back()->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        Gate::authorize('delete', $expense);
        $expense->delete();

        return back()->with('success', 'Expense deleted.');
    }

    public function storeCategory(StoreExpenseCategoryRequest $request): RedirectResponse
    {
        ExpenseCategory::query()->create($request->validated());

        return back()->with('success', 'Expense category added.');
    }
}
