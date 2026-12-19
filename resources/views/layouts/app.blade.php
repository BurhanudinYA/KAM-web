<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Kos Aki Maman')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="home-body flex flex-col min-h-screen">
        @include('partials.navbar')

        <main class="flex-1">
            @yield('content')
        </main>

        @include('partials.footer')
    </body>
</html>
