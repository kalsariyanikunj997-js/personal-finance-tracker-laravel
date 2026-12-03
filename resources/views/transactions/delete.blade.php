@extends('layouts.dashboard')

@section('title', 'Delete transaction')

@section('content')
    <header class="page-header">
        <h1>Delete this transaction?</h1>
        <p class="muted">This cannot be undone.</p>
    </header>

    <div class="card form-card">
        <dl class="detail-list">
            <dt>Date</dt>
            <dd>{{ $transaction->transaction_date->format('d M Y') }}</dd>
            <dt>Category</dt>
            <dd>{{ $transaction->category->name }}</dd>
            <dt>Type</dt>
            <dd>{{ ucfirst($transaction->type) }}</dd>
            <dt>Amount</dt>
            <dd>₹{{ number_format($transaction->amount, 2) }}</dd>
        </dl>

        <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="inline-actions">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger" type="submit">Yes, delete</button>
            <a href="{{ route('transactions.index') }}">Cancel</a>
        </form>
    </div>
@endsection
