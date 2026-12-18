<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/penyewa', 'admin.placeholder', ['judul' => 'Kelola Penyewa'])->name('penyewa');
    Route::view('/kamar', 'admin.placeholder', ['judul' => 'Kelola Kamar'])->name('kamar');
    Route::view('/booking', 'admin.placeholder', ['judul' => 'Kelola Booking'])->name('booking');
    Route::view('/pembayaran', 'admin.placeholder', ['judul' => 'Kelola Pembayaran'])->name('pembayaran');
    Route::view('/laporan', 'admin.placeholder', ['judul' => 'Laporan'])->name('laporan');
});
