<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CsvExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$filters, $from, $to, $base] = $this->prepare($request);

        $user = $request->user();

        $totals = (clone $base)
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as n')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $income = (float) ($totals[Category::TYPE_INCOME]->total ?? 0);
        $expense = (float) ($totals[Category::TYPE_EXPENSE]->total ?? 0);
        $count = (int) $totals->sum('n');

        $byCategory = (clone $base)
            ->where('type', Category::TYPE_EXPENSE)
            ->selectRaw('category_id, SUM(amount) as total, COUNT(*) as n')
            ->groupBy('category_id')
            ->with('category')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'name' => $row->category->name,
                'total' => (float) $row->total,
                'count' => (int) $row->n,
                'percent' => $expense > 0 ? round($row->total / $expense * 100) : 0,
            ]);

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'filters' => $filters,
            'categories' => $user->categories()->orderBy('type')->orderBy('name')->get(),
            'income' => $income,
            'expense' => $expense,
            'net' => $income - $expense,
            'count' => $count,
            'byCategory' => $byCategory,
            'highest' => $byCategory->first(),
            'lowest' => $byCategory->count() > 1 ? $byCategory->last() : null,
        ]);
    }

    public function export(Request $request, CsvExporter $exporter): StreamedResponse
    {
        [, $from, $to, $base] = $this->prepare($request);

        $name = 'pennywise-report-' . $from->format('Y-m-d') . '-to-' . $to->format('Y-m-d') . '.csv';

        return $exporter->transactions($base, $name);
    }

    /**
     * Validate the filters and build the base query for the chosen period.
     */
    private function prepare(Request $request): array
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'type' => ['nullable', Rule::in([Category::TYPE_INCOME, Category::TYPE_EXPENSE])],
            'category_id' => ['nullable', 'integer'],
        ]);

        $from = isset($filters['from'])
            ? Carbon::parse($filters['from'])->startOfDay()
            : now()->startOfMonth();

        $to = isset($filters['to'])
            ? Carbon::parse($filters['to'])->endOfDay()
            : now()->endOfMonth();

        $base = $request->user()->transactions()
            ->whereBetween('transaction_date', [$from->toDateString(), $to->toDateString()])
            ->when($filters['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($filters['category_id'] ?? null, fn ($q, $id) => $q->where('category_id', $id));

        return [$filters, $from, $to, $base];
    }
}