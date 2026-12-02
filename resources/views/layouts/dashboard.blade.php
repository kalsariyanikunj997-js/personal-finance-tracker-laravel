<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PennyWise') | PennyWise</title>
    <link rel="stylesheet" href="{{ asset('css/pennywise.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <p class="brand sidebar-brand">PennyWise</p>

            <nav class="sidebar-nav" aria-label="Main navigation">
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                    Dashboard
                </a>
            </nav>

            <div class="sidebar-user">
                <p class="sidebar-user-name">{{ auth()->user()->name }}</p>
                <p class="muted sidebar-user-email">{{ auth()->user()->email }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-small" type="submit">Log out</button>
                </form>
            </div>
        </aside>

        <main class="app-main">
            @yield('content')
        </main>
    </div>
</body>
</html>