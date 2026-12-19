<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class BookingStatusController extends Controller
{
    public function index()
    {
        $bookings = [
            [
                'kode' => 'BK-001',
                'nama' => 'Rizky Pratama',
                'kamar' => 'A-101',
                'tanggal_masuk' => '2027-01-05',
                'durasi_bulan' => 6,
                'status' => 'Dikonfirmasi',
            ],
            [
                'kode' => 'BK-002',
                'nama' => 'Nadia Putri',
                'kamar' => 'B-201',
                'tanggal_masuk' => '2027-01-12',
                'durasi_bulan' => 3,
                'status' => 'Menunggu Pembayaran',
            ],
        ];

        return view('booking.status', compact('bookings'));
    }
}