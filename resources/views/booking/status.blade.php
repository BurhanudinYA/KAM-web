@extends('layouts.booking-status')

@section('title', 'Status & Riwayat Booking')

@section('content')
<div class="bs-card">
    <h1 style="margin: 0 0 8px;">Status & Riwayat Booking</h1>
    <p style="margin: 0; color: #6b7280;">Pantau pengajuan sewa kamar kos beserta status verifikasinya.</p>

    <table class="bs-table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Penghuni</th>
                <th>Kamar</th>
                <th>Mulai</th>
                <th>Durasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $item)
                <tr>
                    <td>{{ $item['kode'] }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['kamar'] }}</td>
                    <td>{{ $item['tanggal_masuk'] }}</td>
                    <td>{{ $item['durasi_bulan'] }} bulan</td>
                    <td><span class="bs-badge">{{ $item['status'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection