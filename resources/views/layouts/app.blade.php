<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PennyWise') | PennyWise</title>
    <link rel="stylesheet" href="{{ asset('css/pennywise.css') }}">
</head>
<body>
    <main class="container">
        @yield('content')
    </main>
</body>
</html>