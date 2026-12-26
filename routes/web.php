<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakDaruratController;
use App\Http\Controllers\RingkasanPemesananController;

Route::get('/kontak-darurat', [KontakDaruratController::class, 'index'])->name('booking.kontak-darurat');
Route::post('/kontak-darurat', [KontakDaruratController::class, 'store'])->name('booking.simpan');
Route::get('/ringkasan-pemesanan/{kode?}', [RingkasanPemesananController::class, 'show'])->name('booking.ringkasan');
Route::patch('/ringkasan-pemesanan/{kode}/batalkan', [RingkasanPemesananController::class, 'cancel'])->name('booking.batalkan');