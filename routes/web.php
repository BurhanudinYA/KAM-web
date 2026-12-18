<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PenyewaController;
use App\Http\Controllers\Admin\KamarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/penyewa', [PenyewaController::class, 'index'])->name('penyewa');
    Route::post('/penyewa', [PenyewaController::class, 'store'])->name('penyewa.store');
    Route::patch('/penyewa/{id}', [PenyewaController::class, 'update'])->name('penyewa.update');
    Route::delete('/penyewa/{id}', [PenyewaController::class, 'destroy'])->name('penyewa.destroy');
    Route::get('/kamar', [KamarController::class, 'index'])->name('kamar');
    Route::post('/kamar', [KamarController::class, 'store'])->name('kamar.store');
    Route::patch('/kamar/{id}', [KamarController::class, 'update'])->name('kamar.update')->whereNumber('id');
    Route::delete('/kamar/{id}', [KamarController::class, 'destroy'])->name('kamar.destroy')->whereNumber('id');
    Route::view('/booking', 'admin.placeholder', ['judul' => 'Kelola Booking'])->name('booking');
    Route::view('/pembayaran', 'admin.placeholder', ['judul' => 'Kelola Pembayaran'])->name('pembayaran');
    Route::view('/laporan', 'admin.placeholder', ['judul' => 'Laporan'])->name('laporan');
});



