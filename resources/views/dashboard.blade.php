@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <p class="brand">PennyWise</p>
        <h1>Welcome, {{ auth()->user()->name }}</h1>
        <p class="muted">Your dashboard is coming soon.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn" type="submit">Log out</button>
        </form>
    </div>
@endsection