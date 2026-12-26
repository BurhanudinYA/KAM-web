<?php

use App\Http\Controllers\BookingStatusController;
use Illuminate\Support\Facades\Route;

Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/status', [BookingStatusController::class, 'index'])->name('status');
});