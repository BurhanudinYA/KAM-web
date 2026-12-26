<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RingkasanPemesananController;

Route::get('/ringkasan-pemesanan/{kode?}', [RingkasanPemesananController::class, 'show'])->name('booking.ringkasan');
Route::patch('/ringkasan-pemesanan/{kode}/batalkan', [RingkasanPemesananController::class, 'cancel'])->name('booking.batalkan');