<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalIncome = $user->transactions()
            ->where('type', Category::TYPE_INCOME)
            ->sum('amount');

        $totalExpense = $user->transactions()
            ->where('type', Category::TYPE_EXPENSE)
            ->sum('amount');

        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $monthlyTotals = $user->transactions()
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $monthlyIncome = (float) ($monthlyTotals[Category::TYPE_INCOME] ?? 0);
        $monthlyExpense = (float) ($monthlyTotals[Category::TYPE_EXPENSE] ?? 0);

        return view('dashboard', [
            'totalIncome' => (float) $totalIncome,
            'totalExpense' => (float) $totalExpense,
            'netCashFlow' => (float) $totalIncome - (float) $totalExpense,
            'monthlySavings' => $monthlyIncome - $monthlyExpense,
            'monthLabel' => now()->format('F Y'),
        ]);
    }
}