@extends('layouts.booking')

@section('title', 'Form Booking - Kos Aki Maman')

@section('content')
    <!-- Header & Stepper -->
    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Proses Booking</p>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Form Booking Kamar</h1>
        <p class="text-sm text-slate-500 mt-1">Isi data pengajuan sewa kamar untuk memulai pemesanan di Kos Aki Maman.</p>

        <div class="flex flex-wrap items-center gap-4 md:gap-8 mt-6 text-sm">
            <div class="flex items-center gap-2.5 text-indigo-600 font-semibold">
                <span class="w-7 h-7 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xs font-bold">1</span>
                <span>1. Informasi Pribadi</span>
            </div>
            <div class="flex items-center gap-2.5 text-slate-500 font-medium">
                <span class="w-7 h-7 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs font-bold">2</span>
                <span>2. Verifikasi Identitas</span>
            </div>
            <div class="flex items-center gap-2.5 text-slate-500 font-medium">
                <span class="w-7 h-7 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs font-bold">3</span>
                <span>3. Kontak Darurat</span>
            </div>
        </div>
    </div>

    <!-- Flash Ringkasan dari BookingController@store -->
    @if(session('booking_summary'))
        @php $summary = session('booking_summary'); @endphp
        <div class="mb-6 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900">
            <p class="text-sm font-bold mb-2">Pengajuan booking berhasil dikirim!</p>
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                <div>
                    <dt class="text-emerald-700">Nama Lengkap</dt>
                    <dd class="font-semibold text-emerald-950 mt-0.5">{{ $summary['nama'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-emerald-700">Kamar</dt>
                    <dd class="font-semibold text-emerald-950 mt-0.5">{{ $summary['kamar'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-emerald-700">Tanggal Masuk</dt>
                    <dd class="font-semibold text-emerald-950 mt-0.5">{{ $summary['tanggal_masuk'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-emerald-700">Durasi Sewa</dt>
                    <dd class="font-semibold text-emerald-950 mt-0.5">{{ isset($summary['durasi_bulan']) ? $summary['durasi_bulan'] . ' bulan' : '-' }}</dd>
                </div>
            </dl>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Form Booking -->
        <section class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
            <form action="{{ route('booking.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="nama" class="block text-sm font-semibold text-slate-800 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        maxlength="120"
                        required
                        value="{{ old('nama') }}"
                        placeholder="Contoh: Budi Santoso"
                        class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $errors->has('nama') ? 'border-rose-400' : 'border-slate-300' }}"
                    >
                    @error('nama')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kamar" class="block text-sm font-semibold text-slate-800 mb-1.5">
                        Pilih Kamar <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="kamar"
                        name="kamar"
                        required
                        class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $errors->has('kamar') ? 'border-rose-400' : 'border-slate-300' }}"
                    >
                        <option value="">Pilih Kamar</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room }}" @selected(old('kamar') === $room)>
                                Kamar {{ $room }}
                            </option>
                        @endforeach
                    </select>
                    @error('kamar')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="tanggal_masuk" class="block text-sm font-semibold text-slate-800 mb-1.5">
                            Rencana Tanggal Masuk <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="date"
                            id="tanggal_masuk"
                            name="tanggal_masuk"
                            required
                            value="{{ old('tanggal_masuk') }}"
                            class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $errors->has('tanggal_masuk') ? 'border-rose-400' : 'border-slate-300' }}"
                        >
                        @error('tanggal_masuk')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="durasi_bulan" class="block text-sm font-semibold text-slate-800 mb-1.5">
                            Durasi Sewa (Bulan) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="number"
                            id="durasi_bulan"
                            name="durasi_bulan"
                            min="1"
                            max="24"
                            required
                            value="{{ old('durasi_bulan', 1) }}"
                            class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $errors->has('durasi_bulan') ? 'border-rose-400' : 'border-slate-300' }}"
                        >
                        <p class="mt-1.5 text-xs text-slate-500">Pilih durasi antara 1 hingga 24 bulan.</p>
                        @error('durasi_bulan')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                    <a href="/booking/status" class="inline-flex justify-center items-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Lihat Status Booking
                    </a>
                    <button type="submit" class="inline-flex justify-center items-center px-6 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                        Ajukan Booking →
                    </button>
                </div>
            </form>
        </section>

        <!-- Sidebar Ringkasan Pilihan -->
        <aside class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Ringkasan Pilihan</h2>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 mb-5">
                <p id="preview-kamar" class="font-bold text-slate-900">Belum memilih kamar</p>
                <p class="text-xs text-slate-500 mt-1">Kos Aki Maman • Padalarang</p>
            </div>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-3 text-slate-600">
                    <span>Nama</span>
                    <span id="preview-nama" class="font-medium text-slate-900 text-right">-</span>
                </div>
                <div class="flex justify-between gap-3 text-slate-600">
                    <span>Tanggal Masuk</span>
                    <span id="preview-tanggal" class="font-medium text-slate-900 tabular-nums text-right">-</span>
                </div>
                <div class="flex justify-between gap-3 text-slate-600">
                    <span>Durasi Sewa</span>
                    <span id="preview-durasi" class="font-medium text-slate-900 text-right">1 bulan</span>
                </div>
            </div>

            <p class="text-xs text-slate-500 mt-5 leading-relaxed">
                Pastikan data yang diisi sudah sesuai sebelum melanjutkan pengajuan pemesanan kamar.
            </p>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
    const inputNama = document.getElementById('nama');
    const inputKamar = document.getElementById('kamar');
    const inputTanggal = document.getElementById('tanggal_masuk');
    const inputDurasi = document.getElementById('durasi_bulan');

    const previewNama = document.getElementById('preview-nama');
    const previewKamar = document.getElementById('preview-kamar');
    const previewTanggal = document.getElementById('preview-tanggal');
    const previewDurasi = document.getElementById('preview-durasi');

    function updatePreview() {
        previewNama.textContent = inputNama.value.trim() || '-';
        previewKamar.textContent = inputKamar.value ? `Kamar ${inputKamar.value}` : 'Belum memilih kamar';
        previewTanggal.textContent = inputTanggal.value || '-';
        previewDurasi.textContent = inputDurasi.value ? `${inputDurasi.value} bulan` : '-';
    }

    [inputNama, inputKamar, inputTanggal, inputDurasi].forEach((el) => {
        el.addEventListener('input', updatePreview);
        el.addEventListener('change', updatePreview);
    });

    updatePreview();
</script>
@endpush