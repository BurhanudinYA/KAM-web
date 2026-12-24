<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KamarController;

Route::get('/', function () {
    $kamar = [
        [
            'tipe' => 'Tipe A1',
            'harga' => '2.700.000',
            'status' => 'Tersedia',
            'foto' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=600&q=80',
            'fasilitas' => ['Kasur Springbed', 'AC & Meja Belajar', 'Kamar Mandi Dalam'],
        ],
        [
            'tipe' => 'Tipe A2',
            'harga' => '2.700.000',
            'status' => 'Tersedia',
            'foto' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=600&q=80',
            'fasilitas' => ['Kasur Springbed', 'AC & Meja Belajar', 'Kamar Mandi Dalam'],
        ],
        [
            'tipe' => 'Tipe B1',
            'harga' => '1.700.000',
            'status' => 'Tersedia',
            'foto' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=600&q=80',
            'fasilitas' => ['Kasur Single', 'Kipas Angin', 'Kamar Mandi Dalam'],
        ],
        [
            'tipe' => 'Tipe B2',
            'harga' => '1.700.000',
            'status' => 'Tersedia',
            'foto' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=600&q=80',
            'fasilitas' => ['Kasur Single', 'AC', 'Kamar Mandi Dalam'],
        ],
        [
            'tipe' => 'Tipe C1',
            'harga' => '3.500.000',
            'status' => 'Tersedia',
            'foto' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80',
            'fasilitas' => ['Kasur Springbed Queen', 'AC & Lemari', 'Kamar Mandi Dalam', 'Gratis Laundry 1 Bulan'],
        ],
        [
            'tipe' => 'Tipe C2',
            'harga' => '3.500.000',
            'status' => 'Tersedia',
            'foto' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=600&q=80',
            'fasilitas' => ['Kasur Springbed Queen', 'AC & Meja Belajar', 'Kamar Mandi Dalam', 'Gratis Laundry 1 Bulan'],
        ],
        [
            'tipe' => 'Tipe D1',
            'harga' => '1.300.000',
            'status' => 'Tersedia',
            'foto' => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=600&q=80',
            'fasilitas' => ['Kasur Single', 'Kamar Mandi Luar'],
        ],
        [
            'tipe' => 'Tipe D2',
            'harga' => '1.300.000',
            'status' => 'Tersedia',
            'foto' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=600&q=80',
            'fasilitas' => ['Kasur Single', 'Kamar Mandi Luar'],
        ],
    ];

    return view('home', compact('kamar'));
})->name('home');

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/register', fn () => view('auth.register'))->name('register');
Route::get('/lupa-kata-sandi', fn () => view('auth.forgot-password'))->name('password.request');

Route::get('/lokasi', function () {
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

    return view('lokasi', compact('fasilitasTerdekat'));
})->name('lokasi');

Route::get('/kamar', [KamarController::class, 'index'])
    ->name('kamar.index');

Route::get('/kamar/{id}', [KamarController::class, 'show'])
    ->whereNumber('id')
    ->name('kamar.show');

Route::get('/kamar/{id}/status', [KamarController::class, 'cekStatusKamar'])
    ->whereNumber('id')
    ->name('kamar.status');

Route::get('/kamar/{id}/foto', [KamarController::class, 'getFotoKamar'])
    ->whereNumber('id')
    ->name('kamar.foto');
