@extends('layouts.app')

@section('title', 'Daftar Kamar - Kos Aki Maman')

@section('content')
    <section class="kamar-page-section">
        <div class="home-container">
            <div class="kamar-page-header">
                <h1 class="kamar-page-title">Kamar</h1>
                <p class="kamar-page-subtitle">
                    Temukan tempat peristirahatan Anda berikutnya. Ruang hunian yang dirancang dengan cermat, khusus untuk para profesional yang mengutamakan keunggulan dalam ketenangan.
                </p>
            </div>

            <div class="kamar-layout">
                <aside class="kamar-filter-card">
                    <div class="kamar-filter-header">
                        <div class="kamar-filter-title">
                            <svg class="w-4 h-4 text-[#C59D4B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                            </svg>
                            <span>Filter</span>
                        </div>
                        <a href="{{ route('kamar.index') }}" class="kamar-filter-reset">Bersihkan semua</a>
                    </div>

                    <form id="kamar-filter-form" action="{{ route('kamar.index') }}" method="GET">
                        <div class="kamar-filter-group">
                            <label class="kamar-filter-label">Kisaran Harga (Bulanan)</label>
                            <div class="kamar-price-inputs">
                                <input type="number" name="min" value="{{ request('min') }}" placeholder="Min" class="kamar-price-input">
                                <span class="text-slate-400 text-xs">-</span>
                                <input type="number" name="max" value="{{ request('max') }}" placeholder="Max" class="kamar-price-input">
                            </div>
                        </div>

                        <div class="kamar-filter-group">
                            <span class="kamar-filter-label">Status</span>
                            <div class="kamar-checkbox-list">
                                <label class="kamar-checkbox-item">
                                    <input
                                        type="checkbox"
                                        name="status[]"
                                        value="Tersedia"
                                        {{ in_array('Tersedia', (array) request('status', ['Tersedia'])) ? 'checked' : '' }}
                                        class="kamar-checkbox"
                                    >
                                    <span>Tersedia Sekarang</span>
                                </label>
                                <label class="kamar-checkbox-item">
                                    <input
                                        type="checkbox"
                                        name="status[]"
                                        value="Terisi"
                                        {{ in_array('Terisi', (array) request('status', [])) ? 'checked' : '' }}
                                        class="kamar-checkbox"
                                    >
                                    <span>Terisi</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="kamar-filter-btn">Terapkan Filter</button>
                    </form>
                </aside>

                <div class="kamar-list-grid">
                    @forelse ($daftarKamar as $item)
                        @php $isTersedia = $item->status === 'Tersedia'; @endphp
                        <article class="kamar-list-card">
                            <div class="kamar-list-img-wrap">
                                <img
                                    src="{{ $item->foto ?: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=600&q=80' }}"
                                    alt="Kamar {{ $item->nomor_kamar }}"
                                    class="kamar-list-img {{ !$isTersedia ? 'kamar-list-img-occupied' : '' }}"
                                >
                                @if ($isTersedia)
                                    <span class="kamar-badge-available">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="kamar-badge-occupied">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                        Terisi
                                    </span>
                                @endif
                            </div>

                            <div class="kamar-list-body">
                                <div class="kamar-list-top">
                                    <h2 class="kamar-list-name {{ !$isTersedia ? 'kamar-list-name-muted' : '' }}">
                                        Kamar {{ $item->nomor_kamar }}
                                    </h2>
                                    <span class="kamar-type-badge">{{ $item->tipe_kamar }}</span>
                                </div>

                                <div class="kamar-list-price {{ !$isTersedia ? 'kamar-list-price-muted' : '' }}">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }} <span>/ Bulan</span>
                                </div>

                                @if ($item->deskripsi)
                                    <p class="text-xs text-slate-500 mt-3 mb-5 line-clamp-2">{{ $item->deskripsi }}</p>
                                @else
                                    <div class="mb-5"></div>
                                @endif

                                @if ($isTersedia)
                                    <a href="{{ route('kamar.show', $item->id_kamar) }}" class="kamar-btn-outline">
                                        <span>Lihat Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                @else
                                    <button type="button" disabled class="kamar-btn-disabled">Terisi</button>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-8 text-center text-sm text-slate-500">
                            Tidak ada kamar yang sesuai dengan filter.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
