<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Autentikasi') - Kos Aki Maman</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-body">
        <div class="auth-card">
            <div class="auth-header">
                <h1 class="auth-title">Kos Aki Maman</h1>
                @hasSection('subtitle')
                    <p class="auth-subtitle">@yield('subtitle')</p>
                @endif
            </div>

            @yield('content')
        </div>

        <div class="auth-footer">
            @yield('footer_link')
        </div>
    </body>
</html>
