@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <header class="page-header">
        <h1>Welcome back, {{ auth()->user()->name }}</h1>
        <p class="muted">Financial overview &middot; {{ $month->format('F Y') }}</p>
    </header>

    <form method="GET" action="{{ route('dashboard') }}" class="card month-bar">
        <a href="{{ route('dashboard', ['month' => $prevMonth]) }}">&larr; Previous</a>

        <div class="field">
            <label for="month">Month</label>
            <input id="month" name="month" type="month" value="{{ $month->format('Y-m') }}">
        </div>

        <button class="btn" type="submit">Show</button>

        <a href="{{ route('dashboard', ['month' => $nextMonth]) }}">Next &rarr;</a>

        <a class="btn" href="{{ route('transactions.create', ['type' => 'income']) }}">Add income</a>
        <a class="btn" href="{{ route('transactions.create', ['type' => 'expense']) }}">Add expense</a>
    </form>

    <section class="stat-grid" aria-label="Financial summary">
        <x-stat-card label="Total Income" :value="'₹' . number_format($totalIncome, 2)" note="All recorded income" tone="income" />
        <x-stat-card label="Total Expenses" :value="'₹' . number_format($totalExpense, 2)" note="All recorded expenses" tone="expense" />
        <x-stat-card label="Net Cash Flow" :value="'₹' . number_format($netCashFlow, 2)" note="Income minus expenses (tracked)" tone="neutral" />
        <x-stat-card label="Savings This Month" :value="'₹' . number_format($monthlySavings, 2)" :note="$month->format('F Y') . ' income minus expenses'" tone="savings" />
    </section>

    <section class="card panel" aria-labelledby="trend-title">
        <h2 id="trend-title">Income vs expenses, last 6 months</h2>

        <div class="bar-chart" aria-hidden="true">
            @foreach ($trend as $t)
                <div class="bar-group">
                    <div class="bars">
                        <div class="bar bar-income" @style(['height: ' . $t['incomeHeight'] . '%'])></div>
                        <div class="bar bar-expense" @style(['height: ' . $t['expenseHeight'] . '%'])></div>
                    </div>
                    <span class="bar-label">{{ $t['label'] }}</span>
                </div>
            @endforeach
        </div>

        <p class="legend">
            <span class="swatch swatch-income"></span> Income
            <span class="swatch swatch-expense"></span> Expenses
        </p>

        <table class="data-table small-table">
            <caption class="visually-hidden">Monthly income and expenses</caption>
            <thead>
                <tr>
                    <th scope="col">Month</th>
                    <th scope="col" class="num">Income</th>
                    <th scope="col" class="num">Expenses</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($trend as $t)
                    <tr>
                        <td data-label="Month">{{ $t['label'] }}</td>
                        <td data-label="Income" class="num">₹{{ number_format($t['income'], 2) }}</td>
                        <td data-label="Expenses" class="num">₹{{ number_format($t['expense'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="card panel" aria-labelledby="cat-title">
        <h2 id="cat-title">Spending by category &middot; {{ $month->format('F Y') }}</h2>

        @forelse ($categorySpend as $row)
            <div class="cat-row">
                <div class="cat-head">
                    <span>{{ $row['name'] }}</span>
                    <span>₹{{ number_format($row['total'], 2) }} &middot; {{ $row['percent'] }}%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" @style(['width: ' . $row['percent'] . '%'])></div>
                </div>
            </div>
        @empty
            <p class="muted">No expenses recorded for this month.</p>
        @endforelse
    </section>

        <section class="card panel" aria-labelledby="budget-title">
        <h2 id="budget-title">Budgets &middot; {{ $month->format('F Y') }}</h2>

        @forelse ($budgetRows as $row)
            <div class="cat-row">
                <div class="cat-head">
                    <span>{{ $row['budget']->category->name }}</span>
                    <span>₹{{ number_format($row['spent'], 2) }} of ₹{{ number_format((float) $row['budget']->amount, 2) }} &middot; {{ $row['percent'] }}%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar {{ $row['over'] ? 'progress-over' : '' }}" @style(['width: ' . $row['barWidth'] . '%'])></div>
                </div>
                @if ($row['over'])
                    <p class="error">Over budget by ₹{{ number_format(abs($row['remaining']), 2) }}</p>
                @elseif ($row['percent'] >= 80)
                    <p class="warn-text">Heads up: {{ $row['percent'] }}% used.</p>
                @endif
            </div>
        @empty
            <p class="muted">No budgets set for this month. <a href="{{ route('budgets.create', ['month' => $month->format('Y-m')]) }}">Add one</a>.</p>
        @endforelse

        @if ($budgetRows->isNotEmpty())
            <p><a href="{{ route('budgets.index', ['month' => $month->format('Y-m')]) }}">Manage budgets</a></p>
        @endif
    </section>
    
    <section class="card panel" aria-labelledby="recent-title">
        <h2 id="recent-title">Recent transactions</h2>

        @forelse ($recent as $transaction)
            <div class="recent-row">
                <div>
                    <strong>{{ $transaction->category->name }}</strong>
                    <span class="muted">{{ $transaction->transaction_date->format('d M Y') }} &middot; {{ $transaction->payment_method }}</span>
                </div>
                <strong>{{ $transaction->type === 'income' ? '+' : '−' }}₹{{ number_format($transaction->amount, 2) }}</strong>
            </div>
        @empty
            <p class="muted">Nothing yet. Add your first transaction above.</p>
        @endforelse

        @if ($recent->isNotEmpty())
            <p><a href="{{ route('transactions.index') }}">View all transactions</a></p>
        @endif
    </section>
@endsection