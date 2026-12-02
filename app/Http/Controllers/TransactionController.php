<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionFilterRequest;
use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\FinanceTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
       public function index(TransactionFilterRequest $request): View
    {
        $filters = $request->validated();
        $user = $request->user();

        $transactions = $user->transactions()
        ->with('category')
        ->when($filters['q'] ?? null, function ($query, $text)  
        {
            $like = '%'.addcslashes($text, '%_\\').'%';

            $query->where(function ($inner) use ($like) {
                $inner->where('description', 'like', $like)
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
            });
        })
        ->when($filters['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
        ->when($filters['category_id'] ?? null, fn ($q, $id) => $q->where('category_id', $id))
        ->when($filters['from'] ?? null, fn ($q, $date) => $q->whereDate('transaction_date', '>=', $date))
        ->when($filters['to'] ?? null, fn ($q, $date) => $q->whereDate('transaction_date', '<=', $date))
        ->orderByDesc('transaction_date')
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

        return view('transactions.index', [
        'transactions' => $transactions,
        'filters' => $filters,
        'hasFilters' => collect($filters)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty(),
        'categories' => $user->categories()->orderBy('type')->orderBy('name')->get(),
        ]);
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
}