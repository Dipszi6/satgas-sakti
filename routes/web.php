<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LacakController;
use App\Http\Controllers\Ketua\DashboardController as KetuaDashboardController;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporanController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'))->name('home');

Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/buat', [LaporanController::class, 'metode'])->name('create');
    Route::post('/buat', [LaporanController::class, 'simpanMetode'])->name('metode.simpan');

    Route::get('/buat/kontak', [LaporanController::class, 'kontak'])->name('kontak');
    Route::post('/buat/kontak', [LaporanController::class, 'simpanKontak'])->name('kontak.simpan');

    Route::get('/buat/detail', [LaporanController::class, 'rincian'])->name('rincian');
    Route::post('/buat/detail', [LaporanController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('store');

    Route::get('/konfirmasi', [LaporanController::class, 'konfirmasi'])->name('konfirmasi');

    Route::get('/lacak', [LacakController::class, 'form'])->name('lacak');
    Route::post('/lacak', [LacakController::class, 'cek'])
        ->middleware('throttle:20,1')
        ->name('lacak.cek');
    Route::get('/status', [LacakController::class, 'status'])->name('status');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn() => redirect()->route(auth()->user()->homeRoute()))
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
        Route::get('/laporan', [PetugasLaporanController::class, 'index'])->name('laporan.index');
    });

Route::middleware(['auth', 'role:ketua_satgas'])
    ->prefix('ketua')->name('ketua.')->group(function () {
        Route::get('/dashboard', [KetuaDashboardController::class, 'index'])->name('dashboard');
    });

require __DIR__ . '/auth.php';