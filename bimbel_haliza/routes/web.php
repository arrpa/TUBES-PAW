<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;
use App\Models\Murid;
use App\Models\NilaiMurid;
use Illuminate\Support\Facades\Route;

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        $prestasi = Murid::whereIn('id', NilaiMurid::select('murid_id')
            ->groupBy('murid_id')->havingRaw('AVG(skor) >= ?', [Murid::BATAS_PRESTASI]))
            ->groupBy('jenjang')->selectRaw('jenjang, COUNT(*) as jumlah')
            ->pluck('jumlah', 'jenjang');

        return view('landing', [
            'prestasi' => $prestasi,
            'jenjang' => Murid::JENJANG,
            'batasPrestasi' => Murid::BATAS_PRESTASI,
            'promos' => ['img1.png', 'img2.png', 'img3.png', 'img4.png'],
        ]);
    })->name('landing');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Hanya untuk user yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [ScheduleController::class, 'dashboard'])->name('dashboard');

    // Rapor murid hanya ditautkan dari akun yang sedang login.
    Route::middleware('role:murid')->group(function () {
        Route::get('/rapor', [MuridController::class, 'raporSaya'])->name('murid.rapor-saya');
        Route::get('/rapor/export-csv', [MuridController::class, 'exportRaporSaya'])->name('murid.rapor-saya.export');
    });

    // Data pengguna: akses dibatasi pemilik di dalam UserController.
    Route::get('/users/{user}/bukti', [UserController::class, 'bukti'])->name('users.bukti');
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

    // Pengelolaan murid dan penilaian hanya untuk guru dan pemilik.
    Route::middleware('role:guru,pemilik')->group(function () {
        Route::get('/murid', [MuridController::class, 'index'])->name('murid.index');
        Route::get('/murid/tambah', [MuridController::class, 'create'])->name('murid.create');
        Route::post('/murid', [MuridController::class, 'store'])->name('murid.store');
        Route::get('/murid/{murid}/export-csv', [MuridController::class, 'exportCsv'])->name('murid.export');
        Route::get('/murid/{murid}/edit', [MuridController::class, 'edit'])->name('murid.edit');
        Route::put('/murid/{murid}', [MuridController::class, 'update'])->name('murid.update');
        Route::delete('/murid/{murid}', [MuridController::class, 'destroy'])->name('murid.destroy');
        Route::post('/murid/{murid}/nilai', [MuridController::class, 'storeNilai'])->name('murid.nilai.store');
        Route::put('/murid/{murid}/nilai/{nilai}', [MuridController::class, 'updateNilai'])->name('murid.nilai.update');
        Route::delete('/murid/{murid}/nilai/{nilai}', [MuridController::class, 'destroyNilai'])->name('murid.nilai.destroy');
        Route::get('/murid/{murid}', [MuridController::class, 'show'])->name('murid.show');
    });

    // Jadwal: semua peran boleh melihat
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');

    Route::middleware('role:guru,pemilik,murid')->group(function () {
        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/{jenjang}', [KelasController::class, 'show'])->name('kelas.show');
    });
    Route::post('/kelas/{jenjang}/absensi', [KelasController::class, 'saveAttendance'])
        ->middleware('role:guru,pemilik')->name('kelas.absensi.store');

    // Jadwal: hanya guru & pemilik yang boleh menambah, mengubah, menghapus
    Route::middleware('role:guru,pemilik')->group(function () {
        Route::get('/jadwal/tambah', [ScheduleController::class, 'create'])->name('schedules.create');
        Route::post('/jadwal', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::get('/jadwal/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
        Route::put('/jadwal/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    });
});
