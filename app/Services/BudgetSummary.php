<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BudgetSummary
{
    /**
     * Build one row per budget for the given month, with spending figures.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function forMonth(User $user, Carbon $month): Collection
    {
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

        return $budgets->map(function (Budget $budget) use ($spentByCategory) {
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
    }
}