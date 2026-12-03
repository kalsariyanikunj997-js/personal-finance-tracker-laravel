@extends('layouts.dashboard')

@section('title', 'Edit budget')

@section('content')
    <header class="page-header">
        <h1>Edit budget</h1>
        <p class="muted"><a href="{{ route('budgets.index', ['month' => $budget->budget_month->format('Y-m')]) }}">Back to budgets</a></p>
    </header>

    <div class="card form-card">
        <form method="POST" action="{{ route('budgets.update', $budget) }}">
            @csrf
            @method('PUT')

            @include('budgets._form', ['month' => $budget->budget_month->format('Y-m')])

            <button class="btn" type="submit">Save changes</button>
        </form>
    </div>
@endsection