<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PenyewaController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\LaporanController;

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

    Route::get('/booking', [BookingController::class, 'index'])->name('booking');
    Route::patch('/booking/{id}', [BookingController::class, 'update'])->name('booking.update')->whereNumber('id');
    Route::delete('/booking/{id}', [BookingController::class, 'destroy'])->name('booking.destroy')->whereNumber('id');

    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran');
    Route::patch('/pembayaran/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update')->whereNumber('id');
    Route::delete('/pembayaran/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy')->whereNumber('id');

    Route::view('/laporan', 'admin.placeholder', ['judul' => 'Laporan'])->name('laporan');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/cetak', [LaporanController::class, 'print'])->name('laporan.print');
});




