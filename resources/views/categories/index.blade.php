@extends('layouts.dashboard')

@section('title', 'Categories')

@section('content')
    <header class="page-header">
        <h1>Categories</h1>
        <p class="muted">
            Add a new
            <a href="{{ route('categories.create', ['type' => 'income']) }}">income category</a>
            or
            <a href="{{ route('categories.create', ['type' => 'expense']) }}">expense category</a>.
        </p>
    </header>

    @include('categories._table', ['title' => 'Income categories', 'categories' => $incomeCategories])

    @include('categories._table', ['title' => 'Expense categories', 'categories' => $expenseCategories])
@endsection