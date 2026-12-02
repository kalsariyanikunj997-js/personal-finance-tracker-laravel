@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="card">
        <p class="brand">PennyWise</p>
        <h1>Your personal finance tracker</h1>
        <p class="muted">Track income, record expenses and plan monthly budgets.</p>
        <a class="btn" href="{{ route('register') }}">Get started</a>
    </div>
@endsection