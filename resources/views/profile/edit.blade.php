@extends('layouts.dashboard')

@section('title', 'Settings')

@section('content')
    <header class="page-header">
        <h1>Settings</h1>
        <p class="muted">Member since {{ $user->created_at->format('d M Y') }}</p>
    </header>

    <section class="card form-card panel" aria-labelledby="profile-title">
        <h2 id="profile-title">Profile</h2>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="currency">Currency</label>
                <select id="currency" name="currency" required>
                    @foreach ($currencies as $code)
                        <option value="{{ $code }}" @selected(old('currency', $user->currency) === $code)>
                            {{ $code === 'INR' ? 'INR (₹ Indian Rupee)' : $code }}
                        </option>
                    @endforeach
                </select>
                @error('currency') <p class="error">{{ $message }}</p> @enderror
            </div>

            <button class="btn" type="submit">Save profile</button>
        </form>
    </section>

    <section class="card form-card panel" aria-labelledby="password-title">
        <h2 id="password-title">Change password</h2>

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="current_password">Current password</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
                @error('current_password') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">New password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password">
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
            </div>

            <button class="btn" type="submit">Change password</button>
        </form>
    </section>
@endsection