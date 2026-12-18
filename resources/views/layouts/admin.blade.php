<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin' }} — Kos Aki Maman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f7f5] text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-[#e6e2d8] border-r border-stone-300/80 flex flex-col justify-between">
            <div>
                <div class="px-5 pt-6 pb-5 flex flex-col items-center text-center border-b border-stone-300/60">
                    <div class="w-16 h-16 rounded-xl bg-white p-1.5 shadow-sm border border-stone-200 mb-3">
                        <img src="{{ asset('images/logo-kos-aki-maman.svg') }}" alt="Logo Kos Aki Maman" class="w-full h-full object-contain">
                    </div>
                    <div class="text-lg font-bold text-[#0f2447] leading-tight">Kos Aki Maman</div>
                    <div class="text-[11px] text-stone-600 mt-0.5">Premium Management</div>
                </div>

                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
                        ['route' => 'admin.penyewa', 'label' => 'Penyewa'],
                        ['route' => 'admin.kamar', 'label' => 'Kamar'],
                        ['route' => 'admin.booking', 'label' => 'Booking'],
                        ['route' => 'admin.pembayaran', 'label' => 'Pembayaran'],
                        ['route' => 'admin.keluhan', 'label' => 'Keluhan'],
                        ['route' => 'admin.aturan', 'label' => 'Aturan Kos'],
                        ['route' => 'admin.laporan', 'label' => 'Laporan'],
                        ['route' => 'admin.pengaturan', 'label' => 'Pengaturan'],
                    ];
                @endphp

                <nav class="p-3 space-y-1 text-sm">
                    @foreach ($navItems as $item)
                        @php
                            $href = \Illuminate\Support\Facades\Route::has($item['route'])
                                ? route($item['route'])
                                : '#';
                            $active = request()->routeIs($item['route'] . '*');
                        @endphp
                        <a href="{{ $href }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-medium transition {{ $active ? 'bg-[#0b1f3a] text-white shadow-sm' : 'text-stone-700 hover:bg-stone-300/60' }}">
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="p-4">
                <a href="{{ url('/') }}"
                   class="w-full inline-flex items-center justify-center rounded-lg bg-[#0b1f3a] text-white text-sm font-medium py-2.5 hover:bg-[#14315a] transition">
                    Keluar
                </a>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-16 bg-white border-b border-stone-200 px-6 flex items-center justify-between gap-4">
                <form method="GET" action="{{ route('admin.penyewa') }}" class="w-full max-w-md">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari penyewa, kamar..."
                           class="w-full rounded-full border border-stone-200 bg-stone-50/60 px-4 py-2 text-sm focus:outline-none focus:border-[#0b1f3a]">
                </form>

                <div class="flex items-center gap-3 text-slate-600 shrink-0">
                    <button type="button" title="Notifikasi" class="w-8 h-8 rounded-full hover:bg-stone-100 flex items-center justify-center text-sm">🔔</button>
                    <button type="button" title="Bantuan" class="w-8 h-8 rounded-full hover:bg-stone-100 flex items-center justify-center text-sm">?</button>
                    <div class="w-8 h-8 rounded-full bg-[#0b1f3a] text-white text-xs font-semibold flex items-center justify-center">
                        BN
                    </div>
                </div>
            </header>

            <main class="p-6 lg:p-8 flex-1">
                @if (session('status'))
                    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
