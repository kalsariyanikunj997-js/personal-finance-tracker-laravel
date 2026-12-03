@extends('layouts.dashboard')

@section('title', 'Delete category')

@section('content')
    <header class="page-header">
        <h1>Delete category?</h1>
    </header>

    <div class="card form-card">
        <dl class="detail-list">
            <dt>Name</dt>
            <dd>{{ $category->name }}</dd>
            <dt>Type</dt>
            <dd>{{ ucfirst($category->type) }}</dd>
            <dt>Transactions</dt>
            <dd>{{ $category->transactions_count }}</dd>
            <dt>Budgets</dt>
            <dd>{{ $category->budgets_count }}</dd>
        </dl>

        @error('category') <p class="error">{{ $message }}</p> @enderror

        @if ($category->transactions_count > 0 || $category->budgets_count > 0)
            <p class="muted">
                This category is in use, so it cannot be deleted. Move or delete its
                transactions and budgets first.
            </p>
            <a href="{{ route('categories.index') }}">Back to categories</a>
        @else
            <p class="muted">This cannot be undone.</p>

            <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline-actions">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger" type="submit">Yes, delete</button>
                <a href="{{ route('categories.index') }}">Cancel</a>
            </form>
        @endif
    </div>
@endsection