@extends('layouts.dashboard')

@section('title', 'Edit transaction')

@section('content')
    <header class="page-header">
        <h1>Edit {{ $type }}</h1>
        <p class="muted"><a href="{{ route('transactions.index') }}">Back to transactions</a></p>
    </header>

    <div class="card form-card">
        <form method="POST" action="{{ route('transactions.update', $transaction) }}">
            @csrf
            @method('PUT')

            @include('transactions._form')

            <button class="btn" type="submit">Save changes</button>
        </form>
    </div>
@endsection