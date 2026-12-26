<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;


Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/', [BookingController::class, 'create'])->name('form');
    Route::post('/', [BookingController::class, 'store'])->name('store');
});