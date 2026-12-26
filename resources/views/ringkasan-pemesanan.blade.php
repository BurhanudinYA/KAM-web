<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Pemesanan - Kos Aki Maman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 print:hidden">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="text-xl font-bold text-slate-900 tracking-tight">Kos Aki Maman</a>
            <nav class="flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="/" class="hover:text-slate-900">Beranda</a>
                <a href="/aturan-kos" class="hover:text-slate-900">Aturan Kos</a>
                <a href="/booking" class="hover:text-slate-900">Booking</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        <!-- Flash Message -->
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

        @if(!$booking)
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
                <p class="text-slate-600 mb-4">Belum ada data pemesanan kamar yang tersimpan.</p>
                <a href="/kontak-darurat" class="inline-block px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                    Mulai Booking Kamar
                </a>
            </div>
        @else
            <!-- Header Ringkasan -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                        Kode Booking: {{ $booking->kode_booking }}
                    </p>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Ringkasan Pemesanan</h1>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $booking->status_badge['class'] }}">
                        {{ $booking->status_badge['label'] }}
                    </span>
                    <button onclick="window.print()" class="print:hidden px-4 py-1.5 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Cetak
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Kolom Kiri: Data Pribadi, Verifikasi, Kontak Darurat -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Data Pribadi -->
                    <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h2 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100 mb-4">Data Pribadi</h2>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-slate-500 text-xs">Nama Lengkap</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->nama_lengkap }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500 text-xs">Email</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500 text-xs">Nomor Telepon</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->no_hp }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500 text-xs">Rencana Tanggal Masuk</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->tanggal_masuk->translatedFormat('d F Y') }}</dd>
                            </div>
                        </dl>
                    </section>

                    <!-- Data Verifikasi -->
                    <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h2 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100 mb-4">Data Verifikasi Identitas</h2>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-slate-500 text-xs">Nomor KTP (NIK)</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->nik }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500 text-xs">Status / Pekerjaan</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->pekerjaan ?? '-' }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-slate-500 text-xs mb-1.5">Dokumen KTP</dt>
                                @if($booking->foto_ktp)
                                    <img src="{{ asset('storage/' . $booking->foto_ktp) }}" alt="Foto KTP" class="h-36 rounded-xl border border-slate-200 object-cover">
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-medium">
                                        Menunggu Pemeriksaan Admin
                                    </span>
                                @endif
                            </div>
                        </dl>
                    </section>

                    <!-- Kontak Darurat -->
                    <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h2 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100 mb-4">Kontak Darurat</h2>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-slate-500 text-xs">Nama Lengkap</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->kontak_darurat_nama }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500 text-xs">Hubungan</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->kontak_darurat_hubungan }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500 text-xs">Nomor Telepon</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->kontak_darurat_hp }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500 text-xs">Alamat</dt>
                                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->kontak_darurat_alamat ?: '-' }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>

                <!-- Kolom Kanan: Rincian Kamar & Total Pembayaran -->
                <aside class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h2 class="text-base font-bold text-slate-900 mb-4">Rincian Kamar & Biaya</h2>

                        <div class="p-4 rounded-xl bg-indigo-50/70 border border-indigo-100 mb-5">
                            <p class="font-bold text-slate-900">{{ $booking->nama_kamar }}</p>
                            <p class="text-xs text-slate-600 mt-1">Kos Aki Maman • Kota Baru Parahyangan, Padalarang</p>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>Biaya Sewa / bulan</span>
                                <span class="font-medium text-slate-900">Rp {{ number_format($booking->harga_per_bulan, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Durasi Sewa</span>
                                <span class="font-medium text-slate-900">{{ $booking->durasi_sewa }} Bulan</span>
                            </div>
                            <hr class="border-slate-200 my-2">
                            <div class="flex justify-between items-center text-base font-bold text-slate-900">
                                <span>Total Pembayaran</span>
                                <span class="text-indigo-600 text-lg">Rp {{ number_format($booking->total_pembayaran, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Aksi Pengguna -->
                        <div class="mt-6 space-y-3 print:hidden">
                            @if($booking->status === 'pending')
                                <form action="{{ route('booking.batalkan', ['kode' => $booking->kode_booking]) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin membatalkan pemesanan kamar ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full py-2.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-sm font-semibold hover:bg-rose-100 transition">
                                        Batalkan Pemesanan
                                    </button>
                                </form>
                            @endif

                            <a href="/" class="block w-full text-center py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-12 print:hidden">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
            <span>&copy; 2026 Kos Aki Maman. All rights reserved.</span>
            <div class="flex gap-4">
                <a href="#" class="hover:text-slate-800">Instagram</a>
                <a href="#" class="hover:text-slate-800">Terms of Service</a>
                <a href="#" class="hover:text-slate-800">Privacy Policy</a>
            </div>
        </div>
    </footer>

</body>
</html>