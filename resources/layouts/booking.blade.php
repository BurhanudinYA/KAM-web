<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Booking Kos - KAM Web')</title>
    <link rel="stylesheet" href="{{ asset('booking-theme.css') }}">
</head>
<body>
    <header class="bk-header">
        <a class="bk-brand" href="{{ url('/') }}">KAM Web</a>
        <nav class="bk-nav">
            <a href="{{ route('booking.form') }}">Form Booking</a>
            <a href="{{ url('/booking/aturan-kos') }}">Aturan Kos</a>
        </nav>
    </header>

    <main class="bk-container">
        @yield('content')
    </main>
</body>
</html>