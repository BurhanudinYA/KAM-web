<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KAM Web')</title>
    <link rel="stylesheet" href="{{ asset('kos-theme.css') }}">
</head>
<body>
    <header class="kos-header">
        <a class="kos-brand" href="{{ url('/') }}">KAM Web</a>
        <a href="{{ route('booking.rules') }}">Aturan Kos</a>
    </header>

    <main class="kos-container">
        @yield('content')
    </main>
</body>
</html>