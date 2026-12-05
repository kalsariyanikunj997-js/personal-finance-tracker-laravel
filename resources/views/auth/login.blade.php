@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="card auth-card">
        <p class="brand">PennyWise</p>
        <h1>Welcome back</h1>        
        @if (session('status'))
            <div class="alert" role="status">{{ session('status') }}</div>
        @endif


        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>
            <p class="muted"><a href="{{ route('password.request') }}">Forgot your password?</a></p>

            <div class="field check">
                <input id="remember" name="remember" type="checkbox" value="1">
                <label for="remember">Remember me</label>
            </div>

            <button class="btn" type="submit">Log in</button>
        </form>

        <p class="muted">New here? <a href="{{ route('register') }}">Create an account</a></p>
    </div>
@endsection