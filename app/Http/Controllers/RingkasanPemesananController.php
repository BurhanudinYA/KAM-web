<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class RingkasanPemesananController extends Controller
{
    public function show(?string $kode = null)
    {
        $booking = $kode
            ? $this->findBookingByKode($kode)
            : Booking::with(['kamar', 'calonPenyewa'])->latest('id_booking')->first();

        return view('ringkasan-pemesanan', compact('booking'));
    }

    public function cancel(string $kode)
    {
        $booking = $this->findBookingByKode($kode);

        if ($booking->status === 'pending') {
            $booking->update(['status' => 'dibatalkan']);
            return back()->with('success', 'Pemesanan kamar berhasil dibatalkan.');
        }

        return back()->with('error', 'Pemesanan tidak dapat dibatalkan.');
    }

    private function findBookingByKode(string $kode): Booking
    {
        if (! preg_match('/^(?:KAM-)?(\d+)$/i', $kode, $matches)) {
            abort(404);
        }

        return Booking::with(['kamar', 'calonPenyewa'])->findOrFail((int) $matches[1]);
    }
}