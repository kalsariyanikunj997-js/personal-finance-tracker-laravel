@extends('layouts.dashboard')

@section('title', 'Transactions')

@section('content')
    <header class="page-header">
        <h1>Transactions</h1>
        <p class="muted">{{ $transactions->total() }} {{ \Illuminate\Support\Str::plural('record', $transactions->total()) }}</p>
    </header>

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
            <p class="muted">No transactions yet. <a href="{{ route('transactions.create', ['type' => 'expense']) }}">Add your first one</a>.</p>
        @endforelse
    </div>

    {{ $transactions->links() }}
@endsection