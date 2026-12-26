<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Darurat - Kos Aki Maman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="text-xl font-bold text-slate-900 tracking-tight">Kos Aki Maman</a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="/" class="hover:text-slate-900">Beranda</a>
                <a href="/aturan-kos" class="hover:text-slate-900">Aturan Kos</a>
                <a href="/booking" class="text-indigo-600 font-semibold">Booking</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        <!-- Header Proses Booking & Stepper -->
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600 mb-1">Proses Booking</p>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900">Kontak Darurat</h1>
            <p class="text-slate-500 mt-1 text-sm">Masukkan informasi orang terdekat yang dapat dihubungi dalam keadaan darurat.</p>

            <!-- Stepper 3 Langkah -->
            <div class="mt-6 grid grid-cols-3 gap-4 max-w-2xl">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">✓</span>
                    <span class="text-xs sm:text-sm font-medium text-slate-600">1. Informasi Pribadi</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">✓</span>
                    <span class="text-xs sm:text-sm font-medium text-slate-600">2. Verifikasi Identitas</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center">3</span>
                    <span class="text-xs sm:text-sm font-semibold text-indigo-700">3. Kontak Darurat</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Kontak Darurat -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                <form action="{{ route('booking.simpan') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="kontak_darurat_nama" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="kontak_darurat_nama"
                            name="kontak_darurat_nama"
                            value="{{ old('kontak_darurat_nama') }}"
                            placeholder="Contoh: Siti Aminah"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                        >
                        @error('kontak_darurat_nama')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="kontak_darurat_hubungan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Hubungan <span class="text-rose-500">*</span>
                            </label>
                            <select
                                id="kontak_darurat_hubungan"
                                name="kontak_darurat_hubungan"
                                required
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                            >
                                <option value="">Pilih Hubungan</option>
                                @foreach(['Orang Tua', 'Saudara Kandung', 'Pasangan', 'Wali', 'Kerabat Lainnya'] as $hubungan)
                                    <option value="{{ $hubungan }}" {{ old('kontak_darurat_hubungan') == $hubungan ? 'selected' : '' }}>
                                        {{ $hubungan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kontak_darurat_hubungan')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="kontak_darurat_hp" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Nomor Telepon / WhatsApp <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="tel"
                                id="kontak_darurat_hp"
                                name="kontak_darurat_hp"
                                value="{{ old('kontak_darurat_hp') }}"
                                placeholder="+62 819 8755 4321"
                                required
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                            >
                            @error('kontak_darurat_hp')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="kontak_darurat_alamat" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Alamat Kontak Darurat <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <textarea
                            id="kontak_darurat_alamat"
                            name="kontak_darurat_alamat"
                            rows="3"
                            placeholder="Masukkan alamat lengkap kontak darurat..."
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                        >{{ old('kontak_darurat_alamat') }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                        <a href="/verifikasi-identitas" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            ← Kembali
                        </a>
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition shadow-sm">
                            Kirim Pemesanan →
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sidebar Ringkasan Singkat Kamar -->
            <aside class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 h-fit">
                <h2 class="text-base font-bold text-slate-900 mb-4">Kamar yang Dipesan</h2>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 mb-4">
                    <p class="font-semibold text-slate-900">{{ $step1['nama_kamar'] ?? 'Kamar A1 Deluxe' }}</p>
                    <p class="text-xs text-slate-500 mt-1">Kos Aki Maman • Padalarang</p>
                </div>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Harga / bulan</span>
                        <span class="font-medium text-slate-900">Rp {{ number_format($step1['harga_per_bulan'] ?? 2700000, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Durasi sewa</span>
                        <span class="font-medium text-slate-900">{{ $step1['durasi_sewa'] ?? 1 }} Bulan</span>
                    </div>
                    <hr class="border-slate-200 my-2">
                    <div class="flex justify-between text-base font-bold text-slate-900">
                        <span>Estimasi Total</span>
                        <span class="text-indigo-600">
                            Rp {{ number_format(($step1['harga_per_bulan'] ?? 2700000) * ($step1['durasi_sewa'] ?? 1), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Data pribadi dan kontak darurat Anda dijamin kerahasiaannya oleh pengelola Kos Aki Maman.
                </p>
            </aside>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-12">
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