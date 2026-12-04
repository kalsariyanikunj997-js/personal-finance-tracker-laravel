<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\BudgetSummary;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, BudgetSummary $summary): View
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        $month = $request->filled('month')
            ? Carbon::createFromFormat('Y-m-d', $request->query('month') . '-01')->startOfMonth()
            : now()->startOfMonth();

        $user = $request->user();

        $totalIncome = (float) $user->transactions()->where('type', Category::TYPE_INCOME)->sum('amount');
        $totalExpense = (float) $user->transactions()->where('type', Category::TYPE_EXPENSE)->sum('amount');

        $monthStart = $month->toDateString();
        $monthEnd = $month->copy()->endOfMonth()->toDateString();

        $monthlyTotals = $user->transactions()
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $monthlyIncome = (float) ($monthlyTotals[Category::TYPE_INCOME] ?? 0);
        $monthlyExpense = (float) ($monthlyTotals[Category::TYPE_EXPENSE] ?? 0);

        // Last 6 months ending at the selected month
        $firstMonth = $month->copy()->subMonths(5);
        $trendRows = $user->transactions()
            ->whereBetween('transaction_date', [$firstMonth->toDateString(), $monthEnd])
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as ym, type, SUM(amount) as total")
            ->groupBy('ym', 'type')
            ->get();

        $trend = [];
        for ($i = 0; $i < 6; $i++) {
            $m = $firstMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $trend[] = [
                'label' => $m->format('M Y'),
                'income' => (float) $trendRows->where('ym', $key)->where('type', Category::TYPE_INCOME)->sum('total'),
                'expense' => (float) $trendRows->where('ym', $key)->where('type', Category::TYPE_EXPENSE)->sum('total'),
            ];
        }

        $trendMax = max(1, collect($trend)->flatMap(fn ($t) => [$t['income'], $t['expense']])->max());

        $trend = array_map(function ($t) use ($trendMax) {
            $t['incomeHeight'] = round($t['income'] / $trendMax * 100);
            $t['expenseHeight'] = round($t['expense'] / $trendMax * 100);

            return $t;
        }, $trend);

        // Spending by category for the selected month
        $categorySpend = $user->transactions()
            ->where('type', Category::TYPE_EXPENSE)
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'name' => $row->category->name,
                'total' => (float) $row->total,
                'percent' => $monthlyExpense > 0 ? round($row->total / $monthlyExpense * 100) : 0,
            ]);

        $recent = $user->transactions()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('dashboard', [
            'month' => $month,
            'prevMonth' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonth()->format('Y-m'),
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netCashFlow' => $totalIncome - $totalExpense,
            'monthlySavings' => $monthlyIncome - $monthlyExpense,
            'trend' => $trend,
            'categorySpend' => $categorySpend,
            'recent' => $recent,
            'budgetRows' => $summary->forMonth($user, $month),
        ]);
    }
}