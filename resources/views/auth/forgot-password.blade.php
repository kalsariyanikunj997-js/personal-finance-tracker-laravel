@extends('layouts.app')

@section('title', 'Forgot password')

@section('content')
    <div class="card auth-card">
        <p class="brand">PennyWise</p>
        <h1>Forgot your password?</h1>
        <p class="muted">Enter your email and we will send you a reset link.</p>

        @if (session('status'))
            <div class="alert" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <button class="btn" type="submit">Send reset link</button>
        </form>

        <p class="muted"><a href="{{ route('login') }}">Back to log in</a></p>
    </div>
@endsection