@extends('layouts.dashboard')

@section('title', 'Transactions')

@section('content')
    <header class="page-header">
        <h1>Transactions</h1>
        <p class="muted">
            {{ $transactions->total() }}
            {{ \Illuminate\Support\Str::plural('record', $transactions->total()) }}
            @if ($hasFilters) matching your filters @endif
        </p>
    </header>

    <form method="GET" action="{{ route('transactions.index') }}" class="card filter-form">
        <div class="field">
            <label for="q">Search</label>
            <input id="q" name="q" type="search" maxlength="100"
                   value="{{ $filters['q'] ?? '' }}" placeholder="Notes or category">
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
                    <option value="{{ $category->id }}"
                            @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                        {{ $category->name }} ({{ $category->type }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="from">From</label>
            <input id="from" name="from" type="date" value="{{ old('from', $filters['from'] ?? '') }}">
        </div>

        <div class="field">
            <label for="to">To</label>
            <input id="to" name="to" type="date" value="{{ old('to', $filters['to'] ?? '') }}">
            @error('to') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="filter-actions">
            <button class="btn" type="submit">Apply filters</button>
            @if ($hasFilters)
                <a href="{{ route('transactions.index') }}">Clear</a>
            @endif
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
                        </tr>
            @if ($loop->last)
                    </tbody>
                </table>
            @endif
        @empty
            @if ($hasFilters)
                <p class="muted">No transactions match these filters. <a href="{{ route('transactions.index') }}">Clear filters</a>.</p>
            @else
                <p class="muted">No transactions yet. <a href="{{ route('transactions.create', ['type' => 'expense']) }}">Add your first one</a>.</p>
            @endif
        @endforelse
    </div>

    {{ $transactions->links() }}
@endsection