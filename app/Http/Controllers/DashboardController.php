<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $branchId = (int) ($request->session()->get('active_branch_id')
            ?: $user->default_branch_id
            ?: Branch::query()->value('id'));

        $today = now()->toDateString();

        $todaySales = (float) Sale::query()
            ->where('branch_id', $branchId)
            ->where('status', 'completed')
            ->whereDate('sold_at', $today)
            ->sum('total_amount');

        $todayCogs = (float) SaleItem::query()
            ->whereHas('sale', fn ($q) => $q
                ->where('branch_id', $branchId)
                ->where('status', 'completed')
                ->whereDate('sold_at', $today))
            ->selectRaw('COALESCE(SUM(quantity * unit_cost), 0) as total')
            ->value('total');

        $todayExpenses = (float) Expense::query()
            ->where('branch_id', $branchId)
            ->whereDate('expense_date', $today)
            ->sum('amount');

        $totalCustomerDue = (float) Customer::query()->sum('due_balance');

        $lowStockItems = BranchStock::query()
            ->where('branch_id', $branchId)
            ->with(['variant:id,name,product_id', 'variant.product:id,name,alert_quantity,unit_id', 'variant.product.unit:id,short_name'])
            ->whereHas('variant.product', fn ($q) => $q->whereColumn('branch_stocks.quantity', '<=', 'products.alert_quantity'))
            ->orderBy('quantity')
            ->limit(5)
            ->get();

        $recentSales = Sale::query()
            ->where('branch_id', $branchId)
            ->with('customer:id,name')
            ->latest('id')
            ->limit(5)
            ->get(['id', 'invoice_no', 'customer_id', 'total_amount', 'due_amount', 'status', 'sold_at']);

        $startDate = now()->subDays(6)->startOfDay();
        $dailyTotals = Sale::query()
            ->where('branch_id', $branchId)
            ->where('status', 'completed')
            ->where('sold_at', '>=', $startDate)
            ->selectRaw('DATE(sold_at) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $salesChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->toDateString();
            $salesChart[] = [
                'label' => $day->format('d M'),
                'value' => round((float) ($dailyTotals[$key] ?? 0), 2),
            ];
        }

        return Inertia::render('Dashboard', [
            'kpis' => [
                'todaySales' => round($todaySales, 2),
                'todayProfit' => round($todaySales - $todayCogs - $todayExpenses, 2),
                'todayExpenses' => round($todayExpenses, 2),
                'customerDue' => round($totalCustomerDue, 2),
            ],
            'salesChart' => $salesChart,
            'recentSales' => $recentSales,
            'lowStockItems' => $lowStockItems,
        ]);
    }
}
