<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Identitas - Kos Aki Maman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    @php
        $namaKamar = $step1['nama_kamar'] ?? 'Kamar A1 Deluxe';
        $hargaPerBulan = $step1['harga_per_bulan'] ?? 2700000;
        $durasiSewa = $step1['durasi_sewa'] ?? 1;
        $estimasiTotal = $hargaPerBulan * $durasiSewa;
    @endphp

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="text-xl font-bold text-slate-900 tracking-tight">Kos Aki Maman</a>
            <nav class="flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="/" class="hover:text-slate-900">Beranda</a>
                <a href="/aturan-kos" class="hover:text-slate-900">Aturan Kos</a>
                <a href="/booking" class="text-indigo-600 font-semibold">Booking</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        <!-- Header & Stepper -->
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Proses Booking</p>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Verifikasi Identitas</h1>
            <p class="text-sm text-slate-500 mt-1">Lengkapi data diri dan identitas Anda untuk melanjutkan pemesanan kamar.</p>

            <div class="flex flex-wrap items-center gap-4 md:gap-8 mt-6 text-sm">
                <div class="flex items-center gap-2.5 text-emerald-700 font-medium">
                    <span class="w-7 h-7 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-bold">✓</span>
                    <span>1. Informasi Pribadi</span>
                </div>
                <div class="flex items-center gap-2.5 text-indigo-600 font-semibold">
                    <span class="w-7 h-7 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xs font-bold">2</span>
                    <span>2. Verifikasi Identitas</span>
                </div>
                <div class="flex items-center gap-2.5 text-slate-500 font-medium">
                    <span class="w-7 h-7 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs font-bold">3</span>
                    <span>3. Kontak Darurat</span>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Form Verifikasi Identitas -->
            <section class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                <form action="{{ route('booking.verifikasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="nik" class="block text-sm font-semibold text-slate-800 mb-1.5">
                            Nomor KTP (NIK) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            inputmode="numeric"
                            minlength="16"
                            maxlength="20"
                            required
                            value="{{ old('nik', $step2['nik'] ?? '') }}"
                            placeholder="Contoh: 3217012345670001"
                            class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $errors->has('nik') ? 'border-rose-400' : 'border-slate-300' }}"
                        >
                        @error('nik')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="pekerjaan" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                Status / Pekerjaan <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="pekerjaan"
                                name="pekerjaan"
                                maxlength="100"
                                required
                                value="{{ old('pekerjaan', $step2['pekerjaan'] ?? '') }}"
                                placeholder="Contoh: Mahasiswa / Karyawan Swasta"
                                class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $errors->has('pekerjaan') ? 'border-rose-400' : 'border-slate-300' }}"
                            >
                            @error('pekerjaan')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                Tanggal Lahir <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <input
                                type="date"
                                id="tanggal_lahir"
                                name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $step2['tanggal_lahir'] ?? '') }}"
                                class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $errors->has('tanggal_lahir') ? 'border-rose-400' : 'border-slate-300' }}"
                            >
                            @error('tanggal_lahir')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="foto_ktp" class="block text-sm font-semibold text-slate-800 mb-1.5">
                            Foto KTP <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input
                            type="file"
                            id="foto_ktp"
                            name="foto_ktp"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 {{ $errors->has('foto_ktp') ? 'border-rose-400' : '' }}"
                        >
                        <p class="mt-1.5 text-xs text-slate-500">Format JPG, JPEG, atau PNG (maksimal 2 MB).</p>
                        @if(!empty($step2['foto_ktp']))
                            <p class="mt-2 inline-flex items-center px-3 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                                File tersimpan: {{ basename($step2['foto_ktp']) }}
                            </p>
                        @endif
                        @error('foto_ktp')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                        <a href="/booking" class="inline-flex justify-center items-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            ← Kembali
                        </a>
                        <button type="submit" class="inline-flex justify-center items-center px-6 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                            Lanjut ke Kontak Darurat →
                        </button>
                    </div>
                </form>
            </section>

            <!-- Sidebar Ringkasan Kamar -->
            <aside class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <h2 class="text-base font-bold text-slate-900 mb-4">Kamar yang Dipesan</h2>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 mb-5">
                    <p class="font-bold text-slate-900">{{ $namaKamar }}</p>
                    <p class="text-xs text-slate-500 mt-1">Kos Aki Maman • Padalarang</p>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Harga / bulan</span>
                        <span class="font-medium text-slate-900">Rp {{ number_format($hargaPerBulan, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Durasi sewa</span>
                        <span class="font-medium text-slate-900">{{ $durasiSewa }} Bulan</span>
                    </div>
                    <hr class="border-slate-200 my-2">
                    <div class="flex justify-between items-center text-base font-bold text-slate-900">
                        <span>Estimasi Total</span>
                        <span class="text-indigo-600 text-lg">Rp {{ number_format($estimasiTotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <p class="text-xs text-slate-500 mt-5 leading-relaxed">
                    Data pribadi dan dokumen identitas Anda dijamin kerahasiaannya oleh pengelola Kos Aki Maman.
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