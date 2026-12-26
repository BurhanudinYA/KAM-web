<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PenyewaController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\KeluhanController;
use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\PengaturanController;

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

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/cetak', [LaporanController::class, 'print'])->name('laporan.print');

    // Keluhan
    Route::get('/keluhan', [KeluhanController::class, 'index'])->name('keluhan');
    Route::put('/keluhan/{id}/tanggapi', [KeluhanController::class, 'tanggapi'])->name('keluhan.tanggapi')->whereNumber('id');

    // Aturan Kos
    Route::get('/aturan', [AturanController::class, 'index'])->name('aturan');
    Route::post('/aturan', [AturanController::class, 'store'])->name('aturan.store');
    Route::put('/aturan/{id}', [AturanController::class, 'update'])->name('aturan.update')->whereNumber('id');
    Route::delete('/aturan/{id}', [AturanController::class, 'destroy'])->name('aturan.destroy')->whereNumber('id');

    // Pengaturan / Hak Akses Admin
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan', [PengaturanController::class, 'store'])->name('pengaturan.store');
    Route::put('/pengaturan/{id}', [PengaturanController::class, 'update'])->name('pengaturan.update')->whereNumber('id');
    Route::delete('/pengaturan/{id}', [PengaturanController::class, 'destroy'])->name('pengaturan.destroy')->whereNumber('id');
});
