<?php

namespace App\Http\Controllers;

use App\Http\Requests\BudgetRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Models\FinanceTransaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        $month = $request->filled('month')
            ? Carbon::createFromFormat('Y-m-d', $request->query('month') . '-01')->startOfMonth()
            : now()->startOfMonth();

        $user = $request->user();

        $budgets = $user->budgets()
            ->with('category')
            ->whereDate('budget_month', $month->toDateString())
            ->get();

        $spentByCategory = $user->transactions()
            ->where('type', Category::TYPE_EXPENSE)
            ->whereBetween('transaction_date', [
                $month->toDateString(),
                $month->copy()->endOfMonth()->toDateString(),
            ])
            ->selectRaw('category_id, SUM(amount) as spent')
            ->groupBy('category_id')
            ->pluck('spent', 'category_id');

        $rows = $budgets->map(function (Budget $budget) use ($spentByCategory) {
            $limit = (float) $budget->amount;
            $spent = (float) ($spentByCategory[$budget->category_id] ?? 0);
            $percent = $limit > 0 ? ($spent / $limit) * 100 : 0;

            return [
                'budget' => $budget,
                'spent' => $spent,
                'remaining' => $limit - $spent,
                'percent' => round($percent),
                'barWidth' => min(100, round($percent)),
                'over' => $spent > $limit,
            ];
        })->sortBy(fn ($row) => $row['budget']->category->name)->values();

        return view('budgets.index', [
            'rows' => $rows,
            'month' => $month,
            'prevMonth' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonth()->format('Y-m'),
            'totalBudget' => $rows->sum(fn ($row) => (float) $row['budget']->amount),
            'totalSpent' => $rows->sum('spent'),
        ]);
    }

    public function create(Request $request): View
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        return view('budgets.create', [
            'categories' => $this->expenseCategories($request),
            'month' => $request->query('month', now()->format('Y-m')),
        ]);
    }

    public function store(BudgetRequest $request): RedirectResponse
    {
        $budget = $request->user()->budgets()->create($request->validated());

        return redirect()
            ->route('budgets.index', ['month' => $budget->budget_month->format('Y-m')])
            ->with('status', 'Budget added.');
    }

    public function edit(Request $request, Budget $budget): View
    {
        $this->authorize('update', $budget);

        return view('budgets.edit', [
            'budget' => $budget,
            'categories' => $this->expenseCategories($request),
        ]);
    }

    public function update(BudgetRequest $request, Budget $budget): RedirectResponse
    {
        $this->authorize('update', $budget);

        $budget->update($request->validated());

        return redirect()
            ->route('budgets.index', ['month' => $budget->budget_month->format('Y-m')])
            ->with('status', 'Budget updated.');
    }

    public function confirmDelete(Budget $budget): View
    {
        $this->authorize('delete', $budget);

        return view('budgets.delete', ['budget' => $budget->load('category')]);
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        $this->authorize('delete', $budget);

        $month = $budget->budget_month->format('Y-m');
        $budget->delete();

        return redirect()
            ->route('budgets.index', ['month' => $month])
            ->with('status', 'Budget deleted.');
    }

    private function expenseCategories(Request $request)
    {
        return $request->user()
            ->categories()
            ->where('type', Category::TYPE_EXPENSE)
            ->orderBy('name')
            ->get();
    }
}