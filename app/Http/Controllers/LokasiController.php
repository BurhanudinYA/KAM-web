<?php

namespace App\Http\Controllers;

use App\Models\Informasi;

class LokasiController extends Controller
{
    public function index() {
        $informasi = Informasi::first();

        $fasilitasTerdekat = [
            [
                'nama' => 'IKEA Kota Baru Parahyangan',
                'kategori' => 'Perabotan',
                'jarak' => '2.4 km',
                'icon' => 'bag',
            ],
            [
                'nama' => 'Hejo Square KBP',
                'kategori' => 'Belanja & Makan',
                'jarak' => '1.8 km',
                'icon' => 'store',
            ],
            [
                'nama' => 'Stasiun Kereta Api & Whoosh Padalarang',
                'kategori' => 'Kereta Api & Kereta Cepat',
                'jarak' => '7.5 km',
                'icon' => 'train',
            ],
        ];

        return view('lokasi', compact('informasi', 'fasilitasTerdekat'));
    }
}
