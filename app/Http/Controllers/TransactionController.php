<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\FinanceTransaction;
use App\Services\CsvExporter;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $user = $request->user();

        $query = $this->filteredQuery($user->transactions(), $filters)->with('category');

        match ($filters['sort'] ?? 'date_desc') {
            'date_asc' => $query->orderBy('transaction_date')->orderBy('id'),
            'amount_desc' => $query->orderByDesc('amount'),
            'amount_asc' => $query->orderBy('amount'),
            default => $query->orderByDesc('transaction_date')->orderByDesc('id'),
        };

        return view('transactions.index', [
            'transactions' => $query->paginate(10)->withQueryString(),
            'categories' => $user->categories()->orderBy('type')->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function export(Request $request, CsvExporter $exporter): StreamedResponse
    {
        $filters = $this->validatedFilters($request);

        $query = $this->filteredQuery($request->user()->transactions(), $filters);

        return $exporter->transactions($query, 'pennywise-transactions-' . now()->format('Y-m-d') . '.csv');
    }

    public function create(Request $request): View
    {
        $type = $request->query('type', Category::TYPE_EXPENSE);

        abort_unless(in_array($type, [Category::TYPE_INCOME, Category::TYPE_EXPENSE], true), 404);

        $categories = $request->user()
            ->categories()
            ->where('type', $type)
            ->orderBy('name')
            ->get();

        return view('transactions.create', [
            'type' => $type,
            'categories' => $categories,
            'paymentMethods' => FinanceTransaction::PAYMENT_METHODS,
        ]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $request->user()->transactions()->create($request->validated());

        return redirect()
            ->route('dashboard')
            ->with('status', 'Transaction saved.');
    }

    public function edit(Request $request, FinanceTransaction $transaction): View
    {
        $this->authorize('update', $transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'type' => $transaction->type,
            'categories' => $request->user()
                ->categories()
                ->where('type', $transaction->type)
                ->orderBy('name')
                ->get(),
            'paymentMethods' => FinanceTransaction::PAYMENT_METHODS,
        ]);
    }

    public function update(StoreTransactionRequest $request, FinanceTransaction $transaction): RedirectResponse
    {
        $this->authorize('update', $transaction);

        $transaction->update($request->validated());

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaction updated.');
    }

    public function confirmDelete(FinanceTransaction $transaction): View
    {
        $this->authorize('delete', $transaction);

        return view('transactions.delete', [
            'transaction' => $transaction->load('category'),
        ]);
    }

    public function destroy(FinanceTransaction $transaction): RedirectResponse
    {
        $this->authorize('delete', $transaction);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaction deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in([Category::TYPE_INCOME, Category::TYPE_EXPENSE])],
            'category_id' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'sort' => ['nullable', Rule::in(['date_desc', 'date_asc', 'amount_desc', 'amount_asc'])],
        ]);
    }

    private function filteredQuery(HasMany $query, array $filters): HasMany
    {
        return $query
            ->when($filters['q'] ?? null, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('description', 'like', "%{$q}%")
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"));
                });
            })
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['category_id'] ?? null, fn ($query, $id) => $query->where('category_id', $id))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('transaction_date', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('transaction_date', '<=', $to));
    }
}