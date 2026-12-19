<?php

use App\Http\Controllers\AturanKosController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/aturan-kos', [AturanKosController::class, 'index'])->name('rules');
});