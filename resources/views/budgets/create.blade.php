@extends('layouts.dashboard')

@section('title', 'Add budget')

@section('content')
    <header class="page-header">
        <h1>Add budget</h1>
        <p class="muted"><a href="{{ route('budgets.index', ['month' => $month]) }}">Back to budgets</a></p>
    </header>

    <div class="card form-card">
        <form method="POST" action="{{ route('budgets.store') }}">
            @csrf

            @include('budgets._form', ['budget' => null])

            <button class="btn" type="submit">Save budget</button>
        </form>
    </div>
@endsection