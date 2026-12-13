<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LacakController;
use App\Http\Controllers\Petugas\ArtikelController;
use App\Http\Controllers\Petugas\ProfilController;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporanController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Ketua\DashboardController as KetuaDashboardController;
use App\Http\Controllers\Ketua\PemantauanController as KetuaPemantauanController;
use App\Http\Controllers\Ketua\ProfilController as KetuaProfilController;
use App\Http\Controllers\Ketua\RiwayatController as KetuaRiwayatController;
use App\Http\Controllers\Ketua\StatistikController as KetuaStatistikController;
use App\Http\Controllers\Ketua\PetugasController as KetuaPetugasController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Route;


Route::get('/', BerandaController::class)->name('home');
Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi.index');
Route::get('/informasi/sampul/{artikel}', [InformasiController::class, 'sampul'])->name('informasi.sampul');
Route::get('/informasi/{artikel:slug}', [InformasiController::class, 'show'])->name('informasi.show');
Route::get('/faq', FaqController::class)->name('faq');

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
    Route::post('/status/lengkapi', [LacakController::class, 'lengkapi'])
        ->middleware('throttle:10,1')
        ->name('lengkapi');
});

Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
Route::post('/chatbot/tanya', [ChatbotController::class, 'tanya'])
    ->name('chatbot.tanya');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn() => redirect()->route(auth()->user()->homeRoute()))
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
        Route::get('/laporan', [PetugasLaporanController::class, 'index'])->name('laporan.index');

        Route::get('/laporan/{laporan}', [PetugasLaporanController::class, 'show'])->name('laporan.show');
        Route::patch('/laporan/{laporan}/status', [PetugasLaporanController::class, 'ubahStatus'])->name('laporan.status');
        Route::patch('/laporan/{laporan}/urgensi', [PetugasLaporanController::class, 'ubahUrgensi'])->name('laporan.urgensi');
        Route::post('/laporan/{laporan}/catatan', [PetugasLaporanController::class, 'tambahCatatan'])->name('laporan.catatan');
        Route::post('/laporan/{laporan}/pesan', [PetugasLaporanController::class, 'kirimPesan'])->name('laporan.pesan');
        Route::get('/laporan/{laporan}/bukti/{bukti}', [PetugasLaporanController::class, 'unduhBukti'])->name('laporan.bukti');
        Route::get('/laporan/{laporan}/bukti/{bukti}/lihat', [PetugasLaporanController::class, 'lihatBukti'])
            ->middleware('throttle:120,1')
            ->name('laporan.bukti.lihat');
        Route::post('/laporan/{laporan}/reset-pin', [PetugasLaporanController::class, 'resetPin'])
            ->middleware('throttle:10,1')
            ->name('laporan.reset-pin');

        Route::prefix('knowledge-base')->name('kb.')->group(function () {
            Route::get('/', [ArtikelController::class, 'index'])->name('index');
            Route::post('/', [ArtikelController::class, 'store'])->name('store');
            Route::get('/{artikel}', [ArtikelController::class, 'show'])->name('show');
            Route::put('/{artikel}', [ArtikelController::class, 'update'])->name('update');
            Route::patch('/{artikel}/arsip', [ArtikelController::class, 'arsipkan'])->name('arsip');
            Route::patch('/{artikel}/pulihkan', [ArtikelController::class, 'pulihkan'])->name('pulihkan');
            Route::delete('/{artikel}', [ArtikelController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [ProfilController::class, 'edit'])->name('edit');
            Route::patch('/', [ProfilController::class, 'update'])->name('update');
            Route::post('/foto', [ProfilController::class, 'ubahFoto'])->name('foto.ubah');
            Route::get('/foto', [ProfilController::class, 'foto'])->name('foto');
        });
    });

Route::middleware(['auth', 'role:ketua_satgas'])
    ->prefix('ketua')->name('ketua.')->group(function () {
        Route::get('/dashboard', [KetuaDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pemantauan', [KetuaPemantauanController::class, 'index'])->name('pemantauan');
        Route::get('/pemantauan/{laporan}', [KetuaPemantauanController::class, 'show'])->name('laporan.show');

        Route::get('/statistik', [KetuaStatistikController::class, 'index'])->name('statistik');
        Route::get('/riwayat', [KetuaRiwayatController::class, 'index'])->name('riwayat');
        Route::prefix('petugas')->name('petugas.')->group(function () {
            Route::get('/', [KetuaPetugasController::class, 'index'])->name('index');
            Route::post('/', [KetuaPetugasController::class, 'store'])->name('store');
            Route::put('/{petugas}', [KetuaPetugasController::class, 'update'])->name('update');
            Route::patch('/{petugas}/status', [KetuaPetugasController::class, 'ubahStatus'])->name('status');
            Route::post('/{petugas}/reset-sandi', [KetuaPetugasController::class, 'resetSandi'])->name('reset');
        });
        Route::get('/profil', [KetuaProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [KetuaProfilController::class, 'update'])->name('profil.update');
    });

require __DIR__ . '/auth.php';
