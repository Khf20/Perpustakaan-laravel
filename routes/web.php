<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ================================================================
// RUTE PUBLIK (tanpa login)
// ================================================================
Route::get('/', [BukuController::class, 'index'])->name('home');
Route::get('/buku/{id}', [BukuController::class, 'show'])->name('buku.show');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================================================================
// RUTE USER (harus login + role: user)
// ================================================================
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::post('/pinjam/{id_buku}', [TransaksiController::class, 'pinjam'])->name('buku.pinjam');
    Route::get('/riwayat', [TransaksiController::class, 'riwayat'])->name('user.riwayat');
});

// ================================================================
// RUTE ADMIN (harus login + role: admin)
// ================================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Buku
    Route::get('/buku', [AdminController::class, 'indexBuku'])->name('buku.index');
    Route::get('/buku/create', [AdminController::class, 'createBuku'])->name('buku.create');
    Route::post('/buku', [AdminController::class, 'storeBuku'])->name('buku.store');
    Route::get('/buku/{id}/edit', [AdminController::class, 'editBuku'])->name('buku.edit');
    Route::put('/buku/{id}', [AdminController::class, 'updateBuku'])->name('buku.update');
    Route::delete('/buku/{id}', [AdminController::class, 'destroyBuku'])->name('buku.destroy');

    // Laporan Peminjaman
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');

    // Pengembalian Buku
    Route::put('/kembalikan/{id_transaksi}', [AdminController::class, 'kembalikanBuku'])->name('kembalikan');
});