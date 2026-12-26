<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kos Aki Maman')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-2 text-xl font-bold text-slate-900 tracking-tight whitespace-nowrap">
                <span>Kos Aki Maman</span>
                <span class="hidden sm:inline-block text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-600">
                    KAM Web
                </span>
            </a>
            <nav class="flex items-center gap-5 sm:gap-6 text-sm font-medium text-slate-600">
                <a href="/booking" class="{{ request()->is('booking') ? 'text-indigo-600 font-semibold' : 'hover:text-slate-900' }} transition">
                    Form Booking
                </a>
                <a href="/booking/status" class="{{ request()->is('booking/status') ? 'text-indigo-600 font-semibold' : 'hover:text-slate-900' }} transition">
                    Status Booking
                </a>
                <a href="/booking/aturan-kos" class="{{ request()->is('booking/aturan-kos') ? 'text-indigo-600 font-semibold' : 'hover:text-slate-900' }} transition">
                    Aturan Kos
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
            <span>&copy; 2026 Kos Aki Maman. All rights reserved.</span>
            <div class="flex gap-4">
                <a href="#" class="hover:text-slate-800">Instagram</a>
                <a href="#" class="hover:text-slate-800">Terms of Service</a>
                <a href="#" class="hover:text-slate-800">Privacy Policy</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>