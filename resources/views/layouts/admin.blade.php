<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin' }} — Kos Aki Maman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f4ef] text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-[#ece7dc] border-r border-stone-300/70 flex flex-col justify-between">
            <div>
                <div class="px-5 py-5 border-b border-stone-300/70">
                    <div class="text-base font-bold text-[#0f2447]">Kos Aki Maman</div>
                    <div class="text-xs text-stone-600">Panel Pengelola</div>
                </div>

                <nav class="p-3 space-y-1 text-sm">
                    @php
                        $menus = [
                            ['route' => 'admin.dashboard', 'label' => 'Beranda'],
                            ['route' => 'admin.penyewa', 'label' => 'Kelola Penyewa'],
                            ['route' => 'admin.kamar', 'label' => 'Kelola Kamar'],
                            ['route' => 'admin.booking', 'label' => 'Kelola Booking'],
                            ['route' => 'admin.pembayaran', 'label' => 'Kelola Pembayaran'],
                            ['route' => 'admin.laporan', 'label' => 'Laporan'],
                        ];
                    @endphp
                    @foreach ($menus as $menu)
                        @php $active = request()->routeIs($menu['route']); @endphp
                        <a href="{{ route($menu['route']) }}"
                           class="block px-3.5 py-2.5 rounded-lg font-medium transition {{ $active ? 'bg-[#0f2447] text-white' : 'text-stone-700 hover:bg-stone-300/60' }}">
                            {{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="p-4 border-t border-stone-300/70 text-xs text-stone-600">
                Padalarang · KBB
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-16 bg-white border-b border-stone-200 px-6 flex items-center justify-between">
                <h1 class="text-lg font-semibold text-[#0f2447]">{{ $title ?? 'Beranda Admin' }}</h1>
                <div class="text-xs text-slate-500">Admin / Pengelola</div>
            </header>

            <main class="p-6 flex-1">
                @if (session('status'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
