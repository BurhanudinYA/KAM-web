```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Halaman Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Login
Route::get('/login', fn () => view('auth.login'))->name('login');

// Halaman Register
Route::get('/register', fn () => view('auth.register'))->name('register');

// Halaman Lupa Kata Sandi
Route::get('/lupa-kata-sandi', fn () => view('auth.forgot-password'))->name('password.request');
