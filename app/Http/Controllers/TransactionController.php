<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\FinanceTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
        public function index(Request $request): View
    {
        $transactions = $request->user()
            ->transactions()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('transactions.index', ['transactions' => $transactions]);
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