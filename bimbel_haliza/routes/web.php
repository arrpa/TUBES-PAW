<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ScheduleController;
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
        // Gambar promo diletakkan di public/img
        $promos = [
            ['file' => 'img1.png', 'alt' => 'Promo 1', 'title' => 'Promo 1', 'level' => 'all', 'level_label' => 'Semua Jenjang'],
            ['file' => 'img2.png', 'alt' => 'Promo 2', 'title' => 'Promo 2', 'level' => 'all', 'level_label' => 'Semua Jenjang'],
            ['file' => 'img3.png', 'alt' => 'Promo 3', 'title' => 'Promo 3', 'level' => 'all', 'level_label' => 'Semua Jenjang'],
            ['file' => 'img4.png', 'alt' => 'Promo 4', 'title' => 'Promo 4', 'level' => 'all', 'level_label' => 'Semua Jenjang'],
        ];

        return view('dashboard', ['promos' => $promos]);
    })->name('dashboard');

<<<<<<< HEAD

=======
>>>>>>> 3122256c15bb08543f572c99f9abdf87424c43e9
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
});
    // Jadwal: semua peran boleh melihat
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');

    // Jadwal: hanya guru & pemilik yang boleh menambah, mengubah, menghapus
    Route::middleware('role:guru,pemilik')->group(function () {
        Route::get('/jadwal/tambah', [ScheduleController::class, 'create'])->name('schedules.create');
        Route::post('/jadwal', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::get('/jadwal/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
        Route::put('/jadwal/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
<<<<<<< HEAD
    });

=======
    });
>>>>>>> 3122256c15bb08543f572c99f9abdf87424c43e9
