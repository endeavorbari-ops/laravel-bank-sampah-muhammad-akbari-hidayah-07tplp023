<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenarikanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('jenis-sampah', JenisSampahController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Khusus Admin & Petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/setoran/create', [SetoranController::class, 'create'])->name('setoran.create');
        Route::post('/setoran', [SetoranController::class, 'store'])->name('setoran.store');
        Route::patch('/penarikan/{penarikan}/verifikasi', [PenarikanController::class, 'verifikasi'])->name('penarikan.verifikasi');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.pdf');
    });

    // Khusus Nasabah
    Route::middleware('role:nasabah')->group(function () {
        Route::get('/penarikan/create', [PenarikanController::class, 'create'])->name('penarikan.create');
        Route::post('/penarikan', [PenarikanController::class, 'store'])->name('penarikan.store');
    });

    // Akses Bersama
    Route::get('/setoran', [SetoranController::class, 'index'])->name('setoran.index');
    Route::get('/setoran/{setoran}', [SetoranController::class, 'show'])->name('setoran.show');
    Route::get('/penarikan', [PenarikanController::class, 'index'])->name('penarikan.index');
});

require __DIR__.'/auth.php';