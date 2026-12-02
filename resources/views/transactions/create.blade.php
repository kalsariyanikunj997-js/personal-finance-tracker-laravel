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
                <input type="hidden" name="type" value="{{ $type }}">

                <div class="field">
                    <label for="amount">Amount (₹)</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01"
                           value="{{ old('amount') }}" required inputmode="decimal">
                    @error('amount') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Choose a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="transaction_date">Date</label>
                    <input id="transaction_date" name="transaction_date" type="date"
                           value="{{ old('transaction_date', now()->toDateString()) }}"
                           max="{{ now()->toDateString() }}" required>
                    @error('transaction_date') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="payment_method">Payment method</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">Choose a method</option>
                        @foreach ($paymentMethods as $method)
                            <option value="{{ $method }}" @selected(old('payment_method') === $method)>
                                {{ $method }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_method') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="description">Notes (optional)</label>
                    <textarea id="description" name="description" rows="3" maxlength="500">{{ old('description') }}</textarea>
                    @error('description') <p class="error">{{ $message }}</p> @enderror
                </div>

                <button class="btn" type="submit">Save {{ $type }}</button>
            </form>
        @endif
    </div>
@endsection