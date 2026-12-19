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
                        <button type="reset" form="kamar-filter-form" class="kamar-filter-reset">Bersihkan semua</button>
                    </div>

                    <form id="kamar-filter-form" action="{{ route('kamar.index') }}" method="GET">
                        <div class="kamar-filter-group">
                            <label class="kamar-filter-label">Kisaran Harga (Bulanan)</label>
                            <div class="kamar-price-inputs">
                                <input type="number" name="min" placeholder="Min" class="kamar-price-input">
                                <span class="text-slate-400 text-xs">-</span>
                                <input type="number" name="max" placeholder="Max" class="kamar-price-input">
                            </div>
                        </div>

                        <div class="kamar-filter-group">
                            <span class="kamar-filter-label">Status</span>
                            <div class="kamar-checkbox-list">
                                <label class="kamar-checkbox-item">
                                    <input type="checkbox" name="status[]" value="Tersedia" checked class="kamar-checkbox">
                                    <span>Tersedia Sekarang</span>
                                </label>
                                <label class="kamar-checkbox-item">
                                    <input type="checkbox" name="status[]" value="Terisi" class="kamar-checkbox">
                                    <span>Terisi</span>
                                </label>
                            </div>
                        </div>

                        <div class="kamar-filter-group">
                            <span class="kamar-filter-label">Fasilitas</span>
                            <div class="kamar-checkbox-list">
                                <label class="kamar-checkbox-item">
                                    <input type="checkbox" name="fasilitas[]" value="ensuite" class="kamar-checkbox">
                                    <span>En-suite Bathroom</span>
                                </label>
                                <label class="kamar-checkbox-item">
                                    <input type="checkbox" name="fasilitas[]" value="ac" class="kamar-checkbox">
                                    <span>Air Conditioning</span>
                                </label>
                                <label class="kamar-checkbox-item">
                                    <input type="checkbox" name="fasilitas[]" value="wifi" class="kamar-checkbox">
                                    <span>High-Speed WiFi</span>
                                </label>
                                <label class="kamar-checkbox-item">
                                    <input type="checkbox" name="fasilitas[]" value="desk" class="kamar-checkbox">
                                    <span>Work Desk</span>
                                </label>
                                <label class="kamar-checkbox-item">
                                    <input type="checkbox" name="fasilitas[]" value="balcony" class="kamar-checkbox">
                                    <span>Window / Balcony</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="kamar-filter-btn">Terapkan Filter</button>
                    </form>
                </aside>

                <div class="kamar-list-grid">
                    @foreach ($daftarKamar as $item)
                        @php $isTersedia = $item['status'] === 'Tersedia'; @endphp
                        <article class="kamar-list-card {{ $item['featured'] ? 'kamar-list-card-featured' : '' }}">
                            <div class="kamar-list-img-wrap">
                                <img
                                    src="{{ $item['foto'] }}"
                                    alt="{{ $item['nama'] }}"
                                    class="kamar-list-img {{ !$isTersedia ? 'kamar-list-img-occupied' : '' }}"
                                >
                                @if ($isTersedia)
                                    <span class="kamar-badge-available">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                        Available
                                    </span>
                                @else
                                    <span class="kamar-badge-occupied">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                        Occupied
                                    </span>
                                @endif
                            </div>

                            <div class="kamar-list-body">
                                <div class="kamar-list-top">
                                    <h2 class="kamar-list-name {{ !$isTersedia ? 'kamar-list-name-muted' : '' }}">{{ $item['nama'] }}</h2>
                                    <span class="kamar-type-badge">{{ $item['kategori'] }}</span>
                                </div>

                                <div class="kamar-list-price {{ !$isTersedia ? 'kamar-list-price-muted' : '' }}">
                                    Rp {{ $item['harga_format'] }} <span>/ Bulan</span>
                                </div>

                                <div class="kamar-list-specs">
                                    @foreach ($item['ringkas'] as $spec)
                                        <div class="kamar-spec-item">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>{{ $spec }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                @if ($isTersedia)
                                    <a href="{{ route('kamar.show', $item['slug']) }}" class="kamar-btn-outline">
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
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
