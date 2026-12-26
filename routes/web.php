<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VerifikasiIdentitasController;

Route::get('/verifikasi-identitas', [VerifikasiIdentitasController::class, 'index'])->name('booking.verifikasi');
Route::post('/verifikasi-identitas', [VerifikasiIdentitasController::class, 'store'])->name('booking.verifikasi.store');