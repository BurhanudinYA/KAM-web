@extends('layouts.kos')

@section('title', 'Aturan Kos - Kos Aki Maman')

@section('content')
    @php
        $daftarAturan = collect($rules ?? []);

        $styles = [
            [
                'label' => 'Pembayaran',
                'iconBg' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
                'pill' => 'bg-indigo-50 text-indigo-700',
                'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />',
            ],
            [
                'label' => 'Jam Tenang',
                'iconBg' => 'bg-violet-50 text-violet-600 border-violet-100',
                'pill' => 'bg-violet-50 text-violet-700',
                'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />',
            ],
            [
                'label' => 'Tamu & Kunjungan',
                'iconBg' => 'bg-sky-50 text-sky-600 border-sky-100',
                'pill' => 'bg-sky-50 text-sky-700',
                'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />',
            ],
            [
                'label' => 'Keamanan & Fasilitas',
                'iconBg' => 'bg-rose-50 text-rose-600 border-rose-100',
                'pill' => 'bg-rose-50 text-rose-700',
                'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286zm0 13.036h.008v.008H12v-.008z" />',
            ],
            [
                'label' => 'Kebersihan',
                'iconBg' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                'pill' => 'bg-emerald-50 text-emerald-700',
                'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />',
            ],
        ];
    @endphp

    <!-- Hero Banner -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-600 to-slate-900 text-white p-6 sm:p-8 md:p-10 mb-8 shadow-sm">
        <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
        <div class="absolute -bottom-20 -left-10 w-56 h-56 rounded-full bg-indigo-400/20 blur-2xl pointer-events-none"></div>

        <div class="relative flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-xs font-semibold tracking-wide mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                    Tata Tertib Penghuni
                </span>
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight">Aturan Kos</h1>
                <p class="text-indigo-100 text-sm md:text-base mt-2 leading-relaxed">
                    Ketentuan umum penghuni selama masa sewa berlangsung.
                </p>
            </div>

            <div class="flex flex-wrap gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-sm">
                    <p class="text-[11px] uppercase tracking-wider text-indigo-200 font-semibold">Jumlah Aturan</p>
                    <p class="text-xl font-bold mt-0.5">{{ $daftarAturan->count() }} Poin</p>
                </div>
                <div class="px-4 py-2.5 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-sm">
                    <p class="text-[11px] uppercase tracking-wider text-indigo-200 font-semibold">Jam Tenang</p>
                    <p class="text-xl font-bold mt-0.5">22.00 WIB</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Daftar Aturan -->
        <section class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between px-1 mb-2">
                <h2 class="text-base font-bold text-slate-900">Ketentuan yang Berlaku</h2>
                <span class="text-xs font-medium text-slate-500">Wajib dipatuhi bersama</span>
            </div>

            @foreach($daftarAturan as $index => $rule)
                @php $style = $styles[$index % count($styles)]; @endphp
                <article class="group bg-white rounded-2xl border border-slate-200 shadow-sm p-5 hover:border-indigo-200 hover:shadow-md transition duration-200">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-xl border flex items-center justify-center shrink-0 {{ $style['iconBg'] }}">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                {!! $style['svg'] !!}
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                <span class="text-xs font-mono font-bold text-slate-400">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $style['pill'] }}">
                                    {{ $style['label'] }}
                                </span>
                            </div>
                            <p class="text-sm sm:text-[15px] font-medium text-slate-800 leading-relaxed">
                                {{ $rule }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <!-- Sidebar Ringkasan & Aksi -->
        <aside class="space-y-5 lg:sticky lg:top-24">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h2 class="text-base font-bold text-slate-900 mb-3">Ringkasan Penting</h2>
                <p class="text-xs text-slate-500 leading-relaxed mb-5">
                    Seluruh ketentuan diterapkan demi kenyamanan, keamanan, dan kebersihan bersama di lingkungan Kos Aki Maman • Kota Baru Parahyangan, Padalarang.
                </p>

                <div class="space-y-3 text-sm mb-6">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-600 text-xs font-medium">Jam Tenang</span>
                        <span class="text-slate-900 text-xs font-bold">Setelah 22.00 WIB</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-600 text-xs font-medium">Tamu Menginap</span>
                        <span class="text-slate-900 text-xs font-bold">Wajib Lapor Pengurus</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-600 text-xs font-medium">Fasilitas & Keamanan</span>
                        <span class="text-slate-900 text-xs font-bold">Jaga Bersama</span>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <a href="/booking" class="block w-full text-center py-2.5 px-4 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                        Lanjut Booking Kamar →
                    </a>
                    <a href="/booking/status" class="block w-full text-center py-2.5 px-4 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                        Lihat Status Booking
                    </a>
                </div>
            </div>

            <div class="rounded-2xl bg-amber-50 border border-amber-200 p-5">
                <p class="text-xs font-bold text-amber-900 mb-1">Perlu Bantuan atau Izin Tamu?</p>
                <p class="text-xs text-amber-800 leading-relaxed">
                    Silakan lapor atau konfirmasi langsung kepada pengurus kos sebelum membawa tamu menginap.
                </p>
            </div>
        </aside>
    </div>
@endsection