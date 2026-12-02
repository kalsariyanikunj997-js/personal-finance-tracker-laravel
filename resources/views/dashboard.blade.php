@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <header class="page-header">
        <h1>Welcome back, {{ auth()->user()->name }}</h1>
        <p class="muted">Here is your financial overview.</p>
    </header>

    <section class="stat-grid" aria-label="Financial summary">
        <x-stat-card label="Total Income" value="₹0.00" note="All recorded income" tone="income" />
        <x-stat-card label="Total Expenses" value="₹0.00" note="All recorded expenses" tone="expense" />
        <x-stat-card label="Net Cash Flow" value="₹0.00" note="Income minus expenses (tracked)" tone="neutral" />
        <x-stat-card label="Savings This Month" value="₹0.00" note="This month's income minus expenses" tone="savings" />
    </section>
@endsection