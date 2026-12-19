@extends('layouts.app')

@section('title', $kamar['nama'] . ' ' . $kamar['kategori'] . ' - Kos Aki Maman')

@section('content')
    <section class="detail-section">
        <div class="home-container">
            <!-- Breadcrumb -->
            <nav class="detail-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>&rsaquo;</span>
                <a href="{{ route('kamar.index') }}">Kamar</a>
                <span>&rsaquo;</span>
                <span class="detail-breadcrumb-active">{{ $kamar['nama'] }} {{ $kamar['kategori'] }}</span>
            </nav>

            <!-- Atas: Galeri & Card Harga -->
            <div class="detail-top-grid">
                <div class="detail-gallery">
                    <div class="detail-main-img-wrap">
                        <img
                            id="main-room-img"
                            src="{{ $kamar['galeri'][0] }}"
                            alt="{{ $kamar['nama'] }}"
                            class="detail-main-img"
                        >
                    </div>

                    <div class="detail-thumb-grid">
                        @foreach (array_slice($kamar['galeri'], 1, 3) as $thumb)
                            <button
                                type="button"
                                class="detail-thumb-btn"
                                onclick="document.getElementById('main-room-img').src='{{ $thumb }}'"
                            >
                                <img src="{{ $thumb }}" alt="Foto {{ $kamar['nama'] }}" class="detail-thumb-img">
                            </button>
                        @endforeach
                    </div>
                </div>

                <aside class="detail-info-card">
                    <span class="detail-status-badge">{{ $kamar['status'] }}</span>
                    <h1 class="detail-title">{{ $kamar['nama'] }}<br>{{ $kamar['kategori'] }}</h1>

                    <div class="detail-price">
                        Rp {{ $kamar['harga_format'] }} <span>/ bulan</span>
                    </div>

                    <div class="detail-specs-list">
                        <div class="detail-spec-row">
                            <svg class="w-4 h-4 text-[#022140]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                            </svg>
                            <span>Luas: {{ $kamar['luas'] }}</span>
                        </div>
                        <div class="detail-spec-row">
                            <svg class="w-4 h-4 text-[#022140]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>Kapasitas: {{ $kamar['kapasitas'] }}</span>
                        </div>
                        <div class="detail-spec-row">
                            <svg class="w-4 h-4 text-[#022140]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3m3.75-8.25h10.5A2.25 2.25 0 0119.5 6v12a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 18V6a2.25 2.25 0 012.25-2.25z" />
                            </svg>
                            <span>{{ $kamar['arah'] }}</span>
                        </div>
                    </div>

                    <div class="detail-actions">
                        <a href="#" class="detail-btn-primary">
                            <span>Pesan Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="detail-btn-secondary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                            </svg>
                            <span>Tanya Admin</span>
                        </a>
                    </div>
                </aside>
            </div>

            <!-- Bawah: Deskripsi, Fasilitas & Aturan Kos -->
            <div class="detail-bottom-grid">
                <div class="detail-content-col">
                    <div>
                        <h2 class="detail-heading">Tentang Kamar</h2>
                        <div class="detail-desc">
                            @foreach ($kamar['deskripsi'] as $paragraf)
                                <p>{{ $paragraf }}</p>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h2 class="detail-heading">Fasilitas Kamar</h2>
                        <div class="detail-fasilitas-grid">
                            @foreach ($kamar['fasilitas'] as $fas)
                                <div class="detail-fasilitas-item">
                                    <span class="detail-fasilitas-icon">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <span>{{ $fas }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <aside class="detail-rules-card">
                    <h2 class="detail-rules-title">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z" />
                        </svg>
                        <span>Aturan Kos</span>
                    </h2>
                    <ul class="detail-rules-list">
                        @foreach ($aturanKos as $aturan)
                            <li class="detail-rules-item">
                                <svg class="w-4 h-4 detail-rules-check" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ $aturan }}</span>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </section>
@endsection
