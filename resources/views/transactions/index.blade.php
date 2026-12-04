@extends('layouts.dashboard')

@section('title', 'Transactions')

@section('content')
    <header class="page-header">
        <h1>Transactions</h1>
        <p class="muted">{{ $transactions->total() }} {{ \Illuminate\Support\Str::plural('record', $transactions->total()) }}</p>
    </header>

    <form method="GET" action="{{ route('transactions.index') }}" class="card filter-bar">
        <div class="field">
            <label for="q">Search</label>
            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Notes or category">
        </div>

        <div class="field">
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="">All</option>
                <option value="income" @selected(($filters['type'] ?? '') === 'income')>Income</option>
                <option value="expense" @selected(($filters['type'] ?? '') === 'expense')>Expense</option>
            </select>
        </div>

        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">All</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>
                        {{ $category->name }} ({{ $category->type }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="from">From</label>
            <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}">
        </div>

        <div class="field">
            <label for="to">To</label>
            <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}">
            @error('to') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label for="sort">Sort by</label>
            <select id="sort" name="sort">
                <option value="date_desc" @selected(($filters['sort'] ?? 'date_desc') === 'date_desc')>Newest first</option>
                <option value="date_asc" @selected(($filters['sort'] ?? '') === 'date_asc')>Oldest first</option>
                <option value="amount_desc" @selected(($filters['sort'] ?? '') === 'amount_desc')>Amount: high to low</option>
                <option value="amount_asc" @selected(($filters['sort'] ?? '') === 'amount_asc')>Amount: low to high</option>
            </select>
        </div>

        <div class="filter-actions">
            <button class="btn" type="submit">Apply</button>
            <a href="{{ route('transactions.index') }}">Reset</a>
            <a class="btn" href="{{ route('transactions.export', request()->query()) }}">Export CSV</a>
        </div>
    </form>

    <div class="card table-card">
        @forelse ($transactions as $transaction)
            @if ($loop->first)
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Category</th>
                            <th scope="col">Type</th>
                            <th scope="col">Method</th>
                            <th scope="col">Notes</th>
                            <th scope="col" class="num">Amount</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif

                        <tr>
                            <td data-label="Date">{{ $transaction->transaction_date->format('d M Y') }}</td>
                            <td data-label="Category">{{ $transaction->category->name }}</td>
                            <td data-label="Type">
                                <span class="badge badge-{{ $transaction->type }}">{{ ucfirst($transaction->type) }}</span>
                            </td>
                            <td data-label="Method">{{ $transaction->payment_method }}</td>
                            <td data-label="Notes">{{ $transaction->description ?? '—' }}</td>
                            <td data-label="Amount" class="num">
                                {{ $transaction->type === 'income' ? '+' : '−' }}₹{{ number_format($transaction->amount, 2) }}
                            </td>
                            <td data-label="Actions" class="row-actions">
                                <a href="{{ route('transactions.edit', $transaction) }}">Edit</a>
                                <a href="{{ route('transactions.confirm-delete', $transaction) }}">Delete</a>
                            </td>
                        </tr>

            @if ($loop->last)
                    </tbody>
                </table>
            @endif
        @empty
            <p class="muted">No transactions match. <a href="{{ route('transactions.index') }}">Clear filters</a> or <a href="{{ route('transactions.create', ['type' => 'expense']) }}">add one</a>.</p>
        @endforelse
    </div>

    {{ $transactions->links() }}
@endsection