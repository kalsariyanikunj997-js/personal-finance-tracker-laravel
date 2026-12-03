@extends('layouts.dashboard')

@section('title', 'Delete budget')

@section('content')
    <header class="page-header">
        <h1>Delete this budget?</h1>
        <p class="muted">This cannot be undone. Your transactions are not affected.</p>
    </header>

    <div class="card form-card">
        <dl class="detail-list">
            <dt>Category</dt>
            <dd>{{ $budget->category->name }}</dd>
            <dt>Month</dt>
            <dd>{{ $budget->budget_month->format('F Y') }}</dd>
            <dt>Amount</dt>
            <dd>₹{{ number_format((float) $budget->amount, 2) }}</dd>
        </dl>

        <form method="POST" action="{{ route('budgets.destroy', $budget) }}" class="inline-actions">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger" type="submit">Yes, delete</button>
            <a href="{{ route('budgets.index', ['month' => $budget->budget_month->format('Y-m')]) }}">Cancel</a>
        </form>
    </div>
@endsection