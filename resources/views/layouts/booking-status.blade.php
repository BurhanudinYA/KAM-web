<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Status Booking - KAM Web')</title>
    <link rel="stylesheet" href="{{ asset('css/booking-status.css') }}">
</head>
<body>
    <header class="bs-header">
        <a class="bs-brand" href="{{ url('/') }}">KAM Web</a>
        <nav class="bs-nav">
            <a href="{{ url('/booking') }}">Form Booking</a>
            <a href="{{ route('booking.status') }}">Status Booking</a>
            <a href="{{ url('/booking/aturan-kos') }}">Aturan Kos</a>
        </nav>
    </header>

    <main class="bs-container">
        @yield('content')
    </main>
</body>
</html>