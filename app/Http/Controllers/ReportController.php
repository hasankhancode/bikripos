<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user !== null && $user->hasRole('owner', 'manager', 'accountant'), 403);

        $from = (string) $request->query('from', now()->subDays(29)->toDateString());
        $to = (string) $request->query('to', now()->toDateString());
        $branchId = $request->query('branch_id');

        $salesBase = Sale::query()
            ->where('status', 'completed')
            ->whereDate('sold_at', '>=', $from)
            ->whereDate('sold_at', '<=', $to)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $grossSales = (float) (clone $salesBase)->sum('subtotal');
        $discounts = (float) (clone $salesBase)->sum('discount_amount');
        $taxTotal = (float) (clone $salesBase)->sum('tax_amount');
        $netSales = (float) (clone $salesBase)->sum('total_amount');
        $salesCount = (int) (clone $salesBase)->count();

        $cogs = (float) SaleItem::query()
            ->whereHas('sale', fn ($q) => $q
                ->where('status', 'completed')
                ->whereDate('sold_at', '>=', $from)
                ->whereDate('sold_at', '<=', $to)
                ->when($branchId, fn ($bq) => $bq->where('branch_id', $branchId)))
            ->selectRaw('COALESCE(SUM(quantity * unit_cost), 0) as total')
            ->value('total');

        $expenses = (float) Expense::query()
            ->whereDate('expense_date', '>=', $from)
            ->whereDate('expense_date', '<=', $to)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->sum('amount');

        $paymentBreakdown = Payment::query()
            ->where('payable_type', 'sale')
            ->whereDate('paid_at', '>=', $from)
            ->whereDate('paid_at', '<=', $to)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->selectRaw('method, SUM(amount) as total')
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        $topProducts = SaleItem::query()
            ->whereHas('sale', fn ($q) => $q
                ->where('status', 'completed')
                ->whereDate('sold_at', '>=', $from)
                ->whereDate('sold_at', '<=', $to)
                ->when($branchId, fn ($bq) => $bq->where('branch_id', $branchId)))
            ->selectRaw('product_name, SUM(quantity) as qty_sold, SUM(line_total) as revenue')
            ->groupBy('product_name')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        return Inertia::render('reports/Index', [
            'summary' => [
                'salesCount' => $salesCount,
                'grossSales' => round($grossSales, 2),
                'discounts' => round($discounts, 2),
                'taxTotal' => round($taxTotal, 2),
                'netSales' => round($netSales, 2),
                'cogs' => round($cogs, 2),
                'grossProfit' => round($netSales - $cogs, 2),
                'expenses' => round($expenses, 2),
                'netProfit' => round($netSales - $cogs - $expenses, 2),
            ],
            'paymentBreakdown' => $paymentBreakdown,
            'topProducts' => $topProducts,
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'filters' => [
                'from' => $from,
                'to' => $to,
                'branch_id' => $branchId ? (string) $branchId : '',
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->hasRole('owner', 'manager', 'accountant'), 403);

        $from = (string) $request->query('from', now()->subDays(29)->toDateString());
        $to = (string) $request->query('to', now()->toDateString());
        $branchId = $request->query('branch_id');

        $sales = Sale::query()
            ->with(['branch:id,name', 'customer:id,name'])
            ->whereDate('sold_at', '>=', $from)
            ->whereDate('sold_at', '<=', $to)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->orderBy('sold_at')
            ->get();

        return response()->streamDownload(function () use ($sales): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Invoice', 'Date', 'Branch', 'Customer', 'Subtotal', 'Discount', 'VAT', 'Total', 'Paid', 'Due', 'Status']);

            foreach ($sales as $s) {
                fputcsv($handle, [
                    $s->invoice_no,
                    (string) $s->sold_at,
                    $s->branch->name ?? '',
                    $s->customer->name ?? 'Walk-in',
                    $s->subtotal,
                    $s->discount_amount,
                    $s->tax_amount,
                    $s->total_amount,
                    $s->paid_amount,
                    $s->due_amount,
                    $s->status,
                ]);
            }

            fclose($handle);
        }, "bikripos-sales-{$from}-to-{$to}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
