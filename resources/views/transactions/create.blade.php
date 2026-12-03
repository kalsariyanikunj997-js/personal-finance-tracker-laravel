@extends('layouts.dashboard')

@section('title', $type === 'income' ? 'Add income' : 'Add expense')

@section('content')
    <header class="page-header">
        <h1>{{ $type === 'income' ? 'Add income' : 'Add expense' }}</h1>
        <p class="muted">
            Switch to
            <a href="{{ route('transactions.create', ['type' => $type === 'income' ? 'expense' : 'income']) }}">
                {{ $type === 'income' ? 'add expense' : 'add income' }}
            </a>
        </p>
    </header>

    <div class="card form-card">
        @if ($categories->isEmpty())
            <p class="muted">You have no {{ $type }} categories yet.</p>
        @else
            <form method="POST" action="{{ route('transactions.store') }}">
                @csrf

                @include('transactions._form', ['transaction' => null])

                <button class="btn" type="submit">Save {{ $type }}</button>
            </form>
        @endif
    </div>
@endsection