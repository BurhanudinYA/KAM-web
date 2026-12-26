<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KontakDaruratController extends Controller
{
    public function index()
    {
        $step1 = session('booking_step1', [
            'nama_kamar'      => 'Kamar A1 Deluxe',
            'harga_per_bulan' => 2700000,
            'durasi_sewa'     => 1,
            'tanggal_masuk'   => '2026-06-22',
        ]);

        return view('kontak-darurat', compact('step1'));
    }

    public function store(Request $request)
    {
        $step3 = $request->validate([
            'kontak_darurat_nama'     => 'required|string|max:120',
            'kontak_darurat_hubungan' => 'required|string|max:50',
            'kontak_darurat_hp'       => 'required|string|max:25',
            'kontak_darurat_alamat'   => 'nullable|string|max:255',
        ]);

        $step1 = session('booking_step1', [
            'nama_lengkap'    => 'Budi Santoso',
            'email'           => 'budi.santoso@email.com',
            'no_hp'           => '+62 812 3456 7890',
            'tanggal_masuk'   => '2026-06-22',
            'durasi_sewa'     => 1,
            'nama_kamar'      => 'Kamar A1 Deluxe',
            'harga_per_bulan' => 2700000,
        ]);

        $step2 = session('booking_step2', [
            'nik'       => '3171234567890001',
            'pekerjaan' => 'Mahasiswa',
            'foto_ktp'  => null,
        ]);

        $harga  = (int) ($step1['harga_per_bulan'] ?? 2700000);
        $durasi = (int) ($step1['durasi_sewa'] ?? 1);

        $booking = Booking::create([
            'kode_booking'            => 'KAM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id'                 => auth()->id(),
            'nama_kamar'              => $step1['nama_kamar'] ?? 'Kamar A1 Deluxe',
            'harga_per_bulan'         => $harga,
            'durasi_sewa'             => $durasi,
            'total_pembayaran'        => $harga * $durasi,
            'tanggal_masuk'           => $step1['tanggal_masuk'],
            'nama_lengkap'            => $step1['nama_lengkap'],
            'email'                   => $step1['email'],
            'no_hp'                   => $step1['no_hp'],
            'nik'                     => $step2['nik'],
            'pekerjaan'               => $step2['pekerjaan'] ?? null,
            'foto_ktp'                => $step2['foto_ktp'] ?? null,
            'kontak_darurat_nama'     => $step3['kontak_darurat_nama'],
            'kontak_darurat_hubungan' => $step3['kontak_darurat_hubungan'],
            'kontak_darurat_hp'       => $step3['kontak_darurat_hp'],
            'kontak_darurat_alamat'   => $step3['kontak_darurat_alamat'] ?? null,
            'status'                  => 'pending',
        ]);

        session()->forget(['booking_step1', 'booking_step2']);

        return redirect('/booking-status/' . $booking->kode_booking);
    }
}