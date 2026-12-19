@extends('layouts.booking')

@section('title', 'Booking Kamar Kos')

@section('content')
<div class="bk-card">
    <h1 style="margin: 0 0 8px;">Booking Kamar Kos</h1>
    <p style="margin: 0 0 20px; color: #6b7280;">Isi data pengajuan sewa kamar untuk simulasi booking.</p>

    @if (session('booking_summary'))
        <div class="bk-alert">
            <strong>Booking tercatat:</strong>
            {{ session('booking_summary.nama') }} — Kamar {{ session('booking_summary.kamar') }},
            mulai {{ session('booking_summary.tanggal_masuk') }} ({{ session('booking_summary.durasi_bulan') }} bulan).
        </div>
    @endif

    @if ($errors->any())
        <div class="bk-alert" style="background: #fef2f2; border-color: #fecaca; color: #991b1b;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('booking.store') }}">
        @csrf
        <div class="bk-grid">
            <div class="bk-field">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required>
            </div>
            <div class="bk-field">
                <label for="kamar">Pilih Kamar</label>
                <select id="kamar" name="kamar" required>
                    <option value="">-- Pilih --</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room }}" @selected(old('kamar') === $room)>{{ $room }}</option>
                    @endforeach
                </select>
            </div>
            <div class="bk-field">
                <label for="tanggal_masuk">Tanggal Masuk</label>
                <input id="tanggal_masuk" name="tanggal_masuk" type="date" value="{{ old('tanggal_masuk') }}" required>
            </div>
            <div class="bk-field">
                <label for="durasi_bulan">Durasi (Bulan)</label>
                <input id="durasi_bulan" name="durasi_bulan" type="number" min="1" max="24" value="{{ old('durasi_bulan', 1) }}" required>
            </div>
        </div>

        <button class="bk-btn" type="submit">Ajukan Booking</button>
    </form>
</div>
@endsection=