<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Hanya untuk user yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        // Ganti 'file' dengan nama gambar di public/images
        $promos = [
            ['file' => 'promo-1.jpg', 'alt' => 'Promo 1'],
            ['file' => 'promo-2.jpg', 'alt' => 'Promo 2'],
            ['file' => 'promo-3.jpg', 'alt' => 'Promo 3'],
            ['file' => 'promo-4.jpg', 'alt' => 'Promo 4'],
        ];

        return view('dashboard', ['promos' => $promos]);
    })->name('dashboard');
});
