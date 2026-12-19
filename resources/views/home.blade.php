@extends('layouts.app')

@section('title', 'Kos Aki Maman - Hunian Nyaman dan Aman')

@section('content')
    <!-- Hero Section -->
    <section id="beranda" class="hero-section">
        <div class="home-container">
            <div class="hero-grid">
                <div class="hero-content">
                    <div class="hero-badge">
                        <span class="hero-badge-dot"></span>
                        <span>Premium Management</span>
                    </div>

                    <h1 class="hero-title">
                        Hunian Nyaman dan Aman untuk Mahasiswa dan Pekerja
                    </h1>

                    <p class="hero-subtitle">
                        Kos Aki Maman menyediakan kamar nyaman dengan fasilitas lengkap, lingkungan aman, dan lokasi strategis.
                    </p>

                    <div class="hero-actions">
                        <a href="#kamar" class="hero-btn-primary">
                            <span>Lihat Kamar</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('register') }}" class="hero-btn-secondary">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>

                <div class="hero-media">
                    <img
                        src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1000&q=80"
                        alt="Interior Kos Aki Maman"
                        class="hero-image"
                    >
                    <div class="hero-floating-card">
                        <div class="hero-floating-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                        <div>
                            <div class="hero-floating-title">Keamanan 24/7</div>
                            <div class="hero-floating-desc">Terjamin & Terpantau</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Premium -->
    <section id="fasilitas" class="fasilitas-section">
        <div class="home-container">
            <div class="fasilitas-header">
                <h2 class="section-title">Fasilitas Premium</h2>
                <p class="section-subtitle">
                    Nikmati kenyamanan maksimal dengan fasilitas modern yang dirancang untuk mendukung produktivitas dan gaya hidup Anda.
                </p>
            </div>

            <div class="fasilitas-grid">
                <div class="fasilitas-card">
                    <div class="fasilitas-icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z" />
                        </svg>
                    </div>
                    <span class="fasilitas-name">WiFi 24 Jam</span>
                </div>

                <div class="fasilitas-card">
                    <div class="fasilitas-icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <span class="fasilitas-name">CCTV</span>
                </div>

                <div class="fasilitas-card">
                    <div class="fasilitas-icon font-bold text-base">P</div>
                    <span class="fasilitas-name">Area Parkir</span>
                </div>

                <div class="fasilitas-card">
                    <div class="fasilitas-icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                        </svg>
                    </div>
                    <span class="fasilitas-name">Dapur Bersama</span>
                </div>

                <div class="fasilitas-card">
                    <div class="fasilitas-icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                        </svg>
                    </div>
                    <span class="fasilitas-name">Kamar Mandi Bersih</span>
                </div>

                <div class="fasilitas-card">
                    <div class="fasilitas-icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                    </div>
                    <span class="fasilitas-name">Area Santai</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Kamar Tersedia -->
    <section id="kamar" class="kamar-section">
        <div class="home-container">
            <div class="kamar-header">
                <div>
                    <h2 class="section-title">Kamar Tersedia</h2>
                    <p class="section-subtitle">Pilih tipe kamar yang sesuai dengan kebutuhan Anda.</p>
                </div>
                <a href="#kamar" class="kamar-link-all">
                    <span>Lihat Semua Kamar</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="kamar-grid">
                @foreach ($kamar as $item)
                    <div class="kamar-card">
                        <div class="kamar-image-wrapper">
                            <img src="{{ $item['foto'] }}" alt="{{ $item['tipe'] }}" class="kamar-image">
                            <span class="kamar-badge">{{ $item['status'] }}</span>
                        </div>

                        <div class="kamar-body">
                            <h3 class="kamar-title">{{ $item['tipe'] }}</h3>
                            <p class="kamar-price">
                                Rp {{ $item['harga'] }}
                                <span class="kamar-price-unit">/ bulan</span>
                            </p>

                            <ul class="kamar-features">
                                @foreach ($item['fasilitas'] as $f)
                                    <li class="kamar-feature-item">
                                        <svg class="kamar-feature-check" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>{{ $f }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <a href="#" class="kamar-btn-detail">Detail Kamar</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
