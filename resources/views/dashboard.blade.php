@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <header class="page-header">
        <h1>Welcome back, {{ auth()->user()->name }}</h1>
        <p class="muted">Here is your financial overview.</p>
    </header>

    <div class="card">
        <p class="muted">Summary cards and charts are coming in the dashboard phase.</p>
    </div>
@endsection