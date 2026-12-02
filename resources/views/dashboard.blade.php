@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <p class="brand">PennyWise</p>
        <h1>Welcome, {{ auth()->user()->name }}</h1>
        <p class="muted">Your dashboard is coming soon.</p>
    </div>
@endsection