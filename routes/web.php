<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\QrAbsensiController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\SesiAbsensiController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::get('/api/absensi', [AbsensiController::class, 'apiIndex'])
    ->middleware('role:admin,dosen,mahasiswa')
    ->name('api.absensi.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profil.update');
    Route::put('/kata-sandi', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->role . '.dashboard');
    })->name('dashboard');

    // ADMIN
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::view('/pengaturan', 'admin.pengaturan.index')->name('pengaturan');

        Route::resource('dosen', DosenController::class)->except('show');
        Route::resource('mahasiswa', MahasiswaController::class)->except('show');
        Route::resource('kelas', KelasController::class)
            ->parameters(['kelas' => 'kelas'])
            ->except('show');

        // REKAP ABSENSI ADMIN
        Route::get('/rekap-absensi', [RekapAbsensiController::class, 'index'])
            ->name('rekap-absensi');

        Route::get('/sesi-absensi', [SesiAbsensiController::class, 'index'])->name('sesi-absensi.index');
        Route::post('/sesi-absensi', [SesiAbsensiController::class, 'store'])->name('sesi-absensi.store');
        Route::put('/sesi-absensi/{sesiAbsensi}', [SesiAbsensiController::class, 'update'])->name('sesi-absensi.update');
        Route::patch('/sesi-absensi/{sesiAbsensi}', [SesiAbsensiController::class, 'update']);
        Route::delete('/sesi-absensi/{sesiAbsensi}', [SesiAbsensiController::class, 'destroy'])->name('sesi-absensi.destroy');
        Route::post('/sesi-absensi/{sesiAbsensi}/regenerate-token', [SesiAbsensiController::class, 'regenerate'])->name('sesi-absensi.regenerate-token');

        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
        Route::put('/absensi/{absensi}', [AbsensiController::class, 'update'])->name('absensi.update');
        Route::patch('/absensi/{absensi}', [AbsensiController::class, 'update']);
        Route::delete('/absensi/{absensi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
    });

    // DOSEN
    Route::prefix('dosen')->name('dosen.')->middleware('role:dosen')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'dosen'])->name('dashboard');

        Route::get('/absensi-qr', [QrAbsensiController::class, 'dosenIndex'])->name('qr.index');
        Route::post('/absensi-qr', [QrAbsensiController::class, 'buat'])->name('qr.buat');
        Route::get('/absensi-qr/{sesi}', [QrAbsensiController::class, 'tampil'])->name('qr.tampil');
        Route::get('/absensi-qr/{sesi}/token', [QrAbsensiController::class, 'token'])->name('qr.token');
        Route::post('/absensi-qr/{sesi}/tutup', [QrAbsensiController::class, 'tutup'])->name('qr.tutup');

        Route::get('/sesi-absensi', [SesiAbsensiController::class, 'index'])->name('sesi-absensi.index');
        Route::post('/sesi-absensi', [SesiAbsensiController::class, 'store'])->name('sesi-absensi.store');
        Route::put('/sesi-absensi/{sesiAbsensi}', [SesiAbsensiController::class, 'update'])->name('sesi-absensi.update');
        Route::patch('/sesi-absensi/{sesiAbsensi}', [SesiAbsensiController::class, 'update']);
        Route::delete('/sesi-absensi/{sesiAbsensi}', [SesiAbsensiController::class, 'destroy'])->name('sesi-absensi.destroy');
        Route::post('/sesi-absensi/{sesiAbsensi}/regenerate-token', [SesiAbsensiController::class, 'regenerate'])->name('sesi-absensi.regenerate-token');

        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
        Route::put('/absensi/{absensi}', [AbsensiController::class, 'update'])->name('absensi.update');
        Route::patch('/absensi/{absensi}', [AbsensiController::class, 'update']);
        Route::delete('/absensi/{absensi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');

        Route::get('/rekap-absensi', [RekapAbsensiController::class, 'dosen'])->name('rekap-absensi');
    });

    // MAHASISWA
    Route::prefix('mahasiswa')->name('mahasiswa.')->middleware('role:mahasiswa')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');
        Route::get('/scan-qr', [QrAbsensiController::class, 'mahasiswaIndex'])->name('qr.index');
        Route::post('/scan-qr', [QrAbsensiController::class, 'scan'])->name('attendance.scan');
        Route::get('/riwayat-absensi', [AbsensiController::class, 'riwayat'])->name('riwayat-absensi');
    });
});
