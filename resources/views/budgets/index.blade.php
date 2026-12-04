@extends('layouts.dashboard')

@section('title', 'Budgets')

@section('content')
    <header class="page-header">
        <h1>Budgets</h1>
        <p class="muted">{{ $month->format('F Y') }}</p>
    </header>

    <form method="GET" action="{{ route('budgets.index') }}" class="card month-bar">
        <a href="{{ route('budgets.index', ['month' => $prevMonth]) }}">&larr; Previous</a>

        <div class="field">
            <label for="month">Month</label>
            <input id="month" name="month" type="month" value="{{ $month->format('Y-m') }}">
        </div>

        <button class="btn" type="submit">Show</button>

        <a href="{{ route('budgets.index', ['month' => $nextMonth]) }}">Next &rarr;</a>

        <a class="btn" href="{{ route('budgets.create', ['month' => $month->format('Y-m')]) }}">Add budget</a>
    </form>

    @if ($rows->isNotEmpty())
        <p class="muted budget-total">
            Total budgeted ₹{{ number_format($totalBudget, 2) }}
            &middot; spent ₹{{ number_format($totalSpent, 2) }}
        </p>
    @endif

    @forelse ($rows as $row)
        <article class="card budget-card">
            <div class="budget-head">
                <h2>{{ $row['budget']->category->name }}</h2>
                <span class="row-actions">
                    <a href="{{ route('budgets.edit', $row['budget']) }}">Edit</a>
                    <a href="{{ route('budgets.confirm-delete', $row['budget']) }}">Delete</a>
                </span>
            </div>

            <div class="progress" role="progressbar"
                 aria-valuenow="{{ $row['barWidth'] }}" aria-valuemin="0" aria-valuemax="100"
                 aria-label="{{ $row['budget']->category->name }} budget used">
                    <div class="progress-bar {{ $row['over'] ? 'progress-over' : '' }}"
                     @style(['width: ' . $row['barWidth'] . '%'])></div>
            </div>

            <p class="budget-figures">
                <span>Budget ₹{{ number_format((float) $row['budget']->amount, 2) }}</span>
                <span>Spent ₹{{ number_format($row['spent'], 2) }}</span>
                @if ($row['over'])
                    <strong class="over-text">Over by ₹{{ number_format(abs($row['remaining']), 2) }}</strong>
                @else
                    <span>Remaining ₹{{ number_format($row['remaining'], 2) }}</span>
                @endif
                <span>{{ $row['percent'] }}% used</span>
            </p>

            @if ($row['over'])
                <p class="error">Warning: you have exceeded this budget.</p>
            @elseif ($row['percent'] >= 80)
                <p class="warn-text">Heads up: you have used {{ $row['percent'] }}% of this budget.</p>
            @endif
        </article>
    @empty
        <div class="card">
            <p class="muted">No budgets for {{ $month->format('F Y') }} yet.</p>
        </div>
    @endforelse
@endsection