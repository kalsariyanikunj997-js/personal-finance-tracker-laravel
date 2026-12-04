@extends('layouts.dashboard')

@section('title', 'Reports')

@section('content')
    <header class="page-header">
        <h1>Reports</h1>
        <p class="muted">{{ $from->format('d M Y') }} to {{ $to->format('d M Y') }} &middot; {{ $count }} {{ \Illuminate\Support\Str::plural('transaction', $count) }}</p>
    </header>

    <form method="GET" action="{{ route('reports.index') }}" class="card filter-bar">
        <div class="field">
            <label for="from">From</label>
            <input id="from" name="from" type="date" value="{{ $from->toDateString() }}">
        </div>

        <div class="field">
            <label for="to">To</label>
            <input id="to" name="to" type="date" value="{{ $to->toDateString() }}">
            @error('to') <p class="error">{{ $message }}</p> @enderror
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

        <div class="filter-actions">
            <button class="btn" type="submit">Apply</button>
            <a href="{{ route('reports.index') }}">Reset</a>
            <a class="btn" href="{{ route('reports.export', ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'type' => $filters['type'] ?? null, 'category_id' => $filters['category_id'] ?? null]) }}">Export CSV</a>
        </div>
    </form>

    <section class="stat-grid" aria-label="Report summary">
        <x-stat-card label="Total Income" :value="'₹' . number_format($income, 2)" note="In this period" tone="income" />
        <x-stat-card label="Total Expenses" :value="'₹' . number_format($expense, 2)" note="In this period" tone="expense" />
        <x-stat-card label="Net Cash Flow" :value="'₹' . number_format($net, 2)" :note="$net >= 0 ? 'Surplus' : 'Deficit'" tone="neutral" />
        <x-stat-card label="Savings Rate" :value="($income > 0 ? round($net / $income * 100) : 0) . '%'" note="Net as a share of income" tone="savings" />
    </section>

    <section class="card panel" aria-labelledby="highlow-title">
        <h2 id="highlow-title">Spending highlights</h2>

        @if ($highest)
            <p><strong>Highest:</strong> {{ $highest['name'] }} &mdash; ₹{{ number_format($highest['total'], 2) }} ({{ $highest['percent'] }}%)</p>
            @if ($lowest)
                <p><strong>Lowest:</strong> {{ $lowest['name'] }} &mdash; ₹{{ number_format($lowest['total'], 2) }} ({{ $lowest['percent'] }}%)</p>
            @endif
        @else
            <p class="muted">No expenses in this period.</p>
        @endif
    </section>

    <section class="card panel" aria-labelledby="catrep-title">
        <h2 id="catrep-title">Expenses by category</h2>

        @forelse ($byCategory as $row)
            <div class="cat-row">
                <div class="cat-head">
                    <span>{{ $row['name'] }} <span class="muted">({{ $row['count'] }})</span></span>
                    <span>₹{{ number_format($row['total'], 2) }} &middot; {{ $row['percent'] }}%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" @style(['width: ' . $row['percent'] . '%'])></div>
                </div>
            </div>
        @empty
            <p class="muted">Nothing to show for these filters.</p>
        @endforelse
    </section>
@endsection