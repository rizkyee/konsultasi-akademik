<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Mahasiswa\AjukanController;
use App\Http\Controllers\Mahasiswa\RiwayatController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboard;
use App\Http\Controllers\Dosen\MasukController as DosenMasuk;
use App\Http\Controllers\Dosen\DetailController as DosenDetail;

use App\Http\Middleware\IsMahasiswa;
use App\Http\Middleware\IsDosen;

Route::middleware(['web'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::middleware(['auth', IsMahasiswa::class])->group(function () {
        Route::get('/mahasiswa/dashboard', [MahasiswaDashboard::class, 'index'])->name('mahasiswa.dashboard');
        Route::get('/mahasiswa/ajukan-konsultasi', [AjukanController::class, 'create'])->name('mahasiswa.konsultasi.ajukan');

        Route::post('/mahasiswa/ajukan-konsultasi', [AjukanController::class, 'store'])->name('mahasiswa.konsultasi.simpan');
        Route::get('/mahasiswa/riwayat-konsultasi', [RiwayatController::class, 'riwayatKonsultasi'])->name('mahasiswa.konsultasi.riwayat');

        Route::get('/mahasiswa/riwayat-konsultasi/data', [RiwayatController::class, 'riwayatKonsultasiDetail'])->name('mahasiswa.konsultasi.detail');
        Route::get('/mahasiswa/konsultasi/{id}/edit', [RiwayatController::class, 'edit'])->name('mahasiswa.konsultasi.edit');
        Route::put('/mahasiswa/konsultasi/{id}', [RiwayatController::class, 'update'])->name('mahasiswa.konsultasi.update');
    });


    Route::middleware(['auth', IsDosen::class])->group(function () {
        Route::get('/dosen/dashboard', [DosenDashboard::class, 'index'])->name('dosen.dashboard');
        Route::get('/dosen/konsultasi-masuk', [DosenMasuk::class, 'masukKonsultasi'])->name('dosen.konsultasi-masuk');
        Route::put('/dosen/konsultasi/{id}', [DosenMasuk::class, 'update'])->name('dosen.konsultasi.update');
        Route::get('/dosen/konsultasi-detail', [DosenDetail::class, 'detailKonsultasi'])->name('dosen.konsultasi-detail');
        Route::get('/detail-konsultasi', [DosenDetail::class, 'detailKonsultasi'])->name('dosen.detail-konsultasi');
        Route::put('/konsultasi/{id}', [DosenDetail::class, 'update']);
    });
});
