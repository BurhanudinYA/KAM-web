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
                    <div class="w-16 h-16 rounded-xl bg-[#0f2447] border-2 border-[#c9a227] shadow-sm flex items-center justify-center mb-3">
                        <span class="font-serif text-lg font-bold tracking-widest text-[#c9a227]">KAM</span>
                    </div>
                    <div class="text-lg font-bold text-[#0f2447] leading-tight">Kos Aki Maman</div>
                    <div class="text-[11px] text-stone-600 mt-0.5">Premium Management</div>
                </div>

                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
                        ['route' => 'admin.penyewa', 'label' => 'Penyewa', 'icon' => 'users'],
                        ['route' => 'admin.kamar', 'label' => 'Kamar', 'icon' => 'bed'],
                        ['route' => 'admin.booking', 'label' => 'Booking', 'icon' => 'calendar'],
                        ['route' => 'admin.pembayaran', 'label' => 'Pembayaran', 'icon' => 'wallet'],
                        ['route' => 'admin.keluhan', 'label' => 'Keluhan', 'icon' => 'warning'],
                        ['route' => 'admin.aturan', 'label' => 'Aturan Kos', 'icon' => 'scale'],
                        ['route' => 'admin.laporan', 'label' => 'Laporan', 'icon' => 'chart'],
                        ['route' => 'admin.pengaturan', 'label' => 'Pengaturan', 'icon' => 'gear'],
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
                            <x-admin-icon :name="$item['icon']" class="w-4 h-4 shrink-0" />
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
                @php
                    $isKamar = request()->routeIs('admin.kamar*');
                    $isBooking = request()->routeIs('admin.booking*');
                    $isPembayaran = request()->routeIs('admin.pembayaran*');

                    $searchAction = $isKamar
                        ? route('admin.kamar')
                        : ($isBooking
                            ? route('admin.booking')
                            : ($isPembayaran ? route('admin.pembayaran') : route('admin.penyewa')));

                    $searchPlaceholder = $isKamar
                        ? 'Cari kamar...'
                        : ($isBooking
                            ? 'Cari pemesan, kamar...'
                            : ($isPembayaran ? 'Cari pembayaran...' : 'Cari penyewa, kamar...'));
                @endphp
                <form method="GET" action="{{ $searchAction }}" class="w-full max-w-md relative">
                    <x-admin-icon name="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="{{ $searchPlaceholder }}"
                           class="w-full rounded-full border border-stone-200 bg-stone-50/70 pl-10 pr-4 py-2 text-sm focus:outline-none focus:border-[#0b1f3a]">
                </form>

                <div class="flex items-center gap-2.5 text-slate-600 shrink-0">
                    <button type="button" title="Notifikasi" class="relative w-9 h-9 rounded-full hover:bg-stone-100 flex items-center justify-center">
                        <x-admin-icon name="bell" class="w-[18px] h-[18px]" />
                        <span class="w-2 h-2 rounded-full bg-rose-500 absolute top-2 right-2"></span>
                    </button>
                    <button type="button" title="Bantuan" class="w-9 h-9 rounded-full hover:bg-stone-100 flex items-center justify-center">
                        <x-admin-icon name="help" class="w-[18px] h-[18px]" />
                    </button>
                    <div class="w-9 h-9 rounded-full bg-[#0b1f3a] text-white text-xs font-semibold flex items-center justify-center">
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
