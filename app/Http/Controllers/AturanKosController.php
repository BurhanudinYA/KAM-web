<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class AturanKosController extends Controller
{
    public function index()
    {
        $rules = [
            'Pembayaran sewa dilakukan tepat waktu sesuai jadwal.',
            'Jaga ketenangan dan kurangi kebisingan setelah pukul 22.00 WIB.',
            'Tamu menginap wajib melapor kepada pengurus kos.',
            'Dilarang membawa barang terlarang atau merusak fasilitas kamar.',
            'Buang sampah pada tempat yang telah disediakan.',
        ];

        return view('booking.aturan-kos', compact('rules'));
    }
}