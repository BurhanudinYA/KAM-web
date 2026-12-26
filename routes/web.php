<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakDaruratController;

Route::get('/kontak-darurat', [KontakDaruratController::class, 'index'])->name('booking.kontak-darurat');
Route::post('/kontak-darurat', [KontakDaruratController::class, 'store'])->name('booking.simpan');
