@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <header class="page-header">
        <h1>Welcome back, {{ auth()->user()->name }}</h1>
        <p class="muted">Financial overview · {{ $monthLabel }}</p>
    </header>

    <section class="stat-grid" aria-label="Financial summary">
        <x-stat-card label="Total Income" :value="'₹' . number_format($totalIncome, 2)" note="All recorded income" tone="income" />
        <x-stat-card label="Total Expenses" :value="'₹' . number_format($totalExpense, 2)" note="All recorded expenses" tone="expense" />
        <x-stat-card label="Net Cash Flow" :value="'₹' . number_format($netCashFlow, 2)" note="Income minus expenses (tracked)" tone="neutral" />
        <x-stat-card label="Savings This Month" :value="'₹' . number_format($monthlySavings, 2)" :note="$monthLabel . ' income minus expenses'" tone="savings" />
    </section>
@endsection