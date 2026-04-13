<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Petugas;
use App\Http\Controllers\Owner;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/',      [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── ADMIN ───────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('user',      Admin\UserController::class)->parameters(['user' => 'user']);
    Route::resource('tarif',     Admin\TarifController::class)->parameters(['tarif' => 'tarif']);
    Route::resource('area',      Admin\AreaController::class)->parameters(['area' => 'area']);
    Route::resource('kendaraan', Admin\KendaraanController::class)->parameters(['kendaraan' => 'kendaraan']);

    Route::get('/log-aktivitas', [Admin\LogAktivitasController::class, 'index'])->name('log.index');
    Route::get('/transaksi',    [Admin\TransaksiController::class, 'index'])->name('transaksi.index');
});

// ─── PETUGAS ─────────────────────────────────────────────────────────────────
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas'])->group(function () {

    Route::get('/dashboard', [Petugas\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transaksi',                    [Petugas\TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/masuk',              [Petugas\TransaksiController::class, 'masuk'])->name('transaksi.masuk');
    Route::post('/transaksi/cari-kendaraan',    [Petugas\TransaksiController::class, 'cariKendaraan'])->name('transaksi.cari');
    Route::post('/transaksi/masuk',             [Petugas\TransaksiController::class, 'simpanMasuk'])->name('transaksi.simpan-masuk');
    Route::get('/transaksi/{id}/keluar',        [Petugas\TransaksiController::class, 'keluar'])->name('transaksi.keluar');
    Route::post('/transaksi/{id}/keluar',       [Petugas\TransaksiController::class, 'simpanKeluar'])->name('transaksi.simpan-keluar');
    Route::get('/transaksi/{id}/struk',         [Petugas\TransaksiController::class, 'struk'])->name('transaksi.struk');
    Route::get('/transaksi/{id}/struk-pdf',     [Petugas\TransaksiController::class, 'strukPdf'])->name('transaksi.struk-pdf');
});

// ─── OWNER ───────────────────────────────────────────────────────────────────
Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function () {

    Route::get('/dashboard', [Owner\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/rekap',     [Owner\DashboardController::class, 'rekap'])->name('rekap');
});
