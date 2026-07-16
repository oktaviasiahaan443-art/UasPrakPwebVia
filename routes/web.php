<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Admin Routes (hanya untuk admin_lapangan)
Route::middleware(['auth', 'role:admin_lapangan'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // CRUD Lapangan - Manual
    Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
    Route::get('/lapangan/create', [LapanganController::class, 'create'])->name('lapangan.create');
    Route::post('/lapangan', [LapanganController::class, 'store'])->name('lapangan.store');
    Route::get('/lapangan/{lapangan}/edit', [LapanganController::class, 'edit'])->name('lapangan.edit');
    Route::put('/lapangan/{lapangan}', [LapanganController::class, 'update'])->name('lapangan.update');
    Route::delete('/lapangan/{lapangan}', [LapanganController::class, 'destroy'])->name('lapangan.destroy');
    
    // Reservasi Admin
    Route::get('/reservasi', [ReservasiController::class, 'adminIndex'])->name('reservasi.index');
    Route::patch('/reservasi/{reservasi}/status', [ReservasiController::class, 'updateStatus'])->name('reservasi.update-status');
    Route::get('/verifikasi', [ReservasiController::class, 'verifikasi'])->name('verifikasi');
    
    // PDF Routes
    Route::get('/pdf/kwitansi/{reservasi}', [PdfController::class, 'cetakKwitansi'])->name('pdf.kwitansi');
    Route::get('/pdf/laporan', [PdfController::class, 'laporanSemua'])->name('pdf.laporan');
});

// Member Routes (hanya untuk member)
Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    // Dashboard Member
    Route::get('/dashboard', function () {
        return view('member.dashboard');
    })->name('dashboard');
    
    // Reservasi Member
    Route::get('/reservasi/create', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/history', [ReservasiController::class, 'history'])->name('reservasi.history');
});

// Fallback route untuk 404
Route::fallback(function () {
    return view('errors.404');
});