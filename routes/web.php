<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'registrasi'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('lupa-kata-sandi', fn() => view('auth.forgot-password'))->name('password.request');
Route::get('/', fn () => 'Berhasil login sebagai: ' . auth()->user()->nama)->name('home');
