<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class RingkasanPemesananController extends Controller
{
    public function show(?string $kode = null)
    {
        $booking = $kode
            ? Booking::where('kode_booking', $kode)->firstOrFail()
            : Booking::latest()->first();

        return view('ringkasan-pemesanan', compact('booking'));
    }

    public function cancel(string $kode)
    {
        $booking = Booking::where('kode_booking', $kode)->firstOrFail();

        if ($booking->status === 'pending') {
            $booking->update(['status' => 'dibatalkan']);
            return back()->with('success', 'Pemesanan kamar berhasil dibatalkan.');
        }

        return back()->with('error', 'Pemesanan tidak dapat dibatalkan.');
    }
}