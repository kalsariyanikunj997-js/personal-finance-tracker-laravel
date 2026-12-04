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

                <a href="{{ route('transactions.index') }}"
                   class="{{ request()->routeIs('transactions.index', 'transactions.edit', 'transactions.confirm-delete') ? 'active' : '' }}">
                    Transactions
                </a>

                @php($addType = request()->query('type', 'expense'))

                <a href="{{ route('transactions.create', ['type' => 'income']) }}"
                   class="{{ request()->routeIs('transactions.create') && $addType === 'income' ? 'active' : '' }}">
                    Add income
                </a>

                <a href="{{ route('transactions.create', ['type' => 'expense']) }}"
                   class="{{ request()->routeIs('transactions.create') && $addType === 'expense' ? 'active' : '' }}">
                    Add expense
                </a>

                <a href="{{ route('categories.index') }}"
                   class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    Categories
                </a>

                <a href="{{ route('budgets.index') }}"
                   class="{{ request()->routeIs('budgets.*') ? 'active' : '' }}">
                    Budgets
                </a>

                
                <a href="{{ route('reports.index') }}"
                   class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    Reports
                </a>
                
                <a href="{{ route('profile.edit') }}"
                   class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    Settings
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
            @if (session('status'))
                <div class="alert" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>