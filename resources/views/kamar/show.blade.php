@extends('layouts.app')

@section('title', 'Kamar ' . $kamar->nomor_kamar . ' (' . $kamar->tipe_kamar . ') - Kos Aki Maman')

@section('content')
    <section class="detail-section">
        <div class="home-container">
            <nav class="detail-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>&rsaquo;</span>
                <a href="{{ route('kamar.index') }}">Kamar</a>
                <span>&rsaquo;</span>
                <span class="detail-breadcrumb-active">Kamar {{ $kamar->nomor_kamar }} ({{ $kamar->tipe_kamar }})</span>
            </nav>

            <div class="detail-top-grid">
                <div class="detail-gallery">
                    <div class="detail-main-img-wrap">
                        <img
                            id="main-room-img"
                            src="{{ $kamar->foto ?: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80' }}"
                            alt="Kamar {{ $kamar->nomor_kamar }}"
                            class="detail-main-img"
                        >
                    </div>
                </div>

                <aside class="detail-info-card">
                    <span class="detail-status-badge">{{ $kamar->status }}</span>
                    <h1 class="detail-title">Kamar {{ $kamar->nomor_kamar }}<br>{{ $kamar->tipe_kamar }}</h1>

                    <div class="detail-price">
                        Rp {{ number_format($kamar->harga, 0, ',', '.') }} <span>/ bulan</span>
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

            <div class="detail-bottom-grid">
                <div class="detail-content-col">
                    <div>
                        <h2 class="detail-heading">Tentang Kamar</h2>
                        <div class="detail-desc">
                            <p>{{ $kamar->deskripsi ?: 'Belum ada deskripsi untuk kamar ini.' }}</p>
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
                        @forelse ($aturanKos as $aturan)
                            <li class="detail-rules-item">
                                <svg class="w-4 h-4 detail-rules-check" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ $aturan->isi_aturan }}</span>
                            </li>
                        @empty
                            <li class="text-xs text-slate-500">Belum ada aturan kos yang ditambahkan.</li>
                        @endforelse
                    </ul>
                </aside>
            </div>
        </div>
    </section>
@endsection
