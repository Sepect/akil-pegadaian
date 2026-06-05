<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\InboundController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () { return redirect('/dashboard'); });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'exportPdf'])->name('laporan.export');
    
    // Profil
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');

    // Khusus Admin
    Route::middleware('role:Admin Gudang')->group(function () {
        Route::get('/lokasi', [LocationController::class, 'index'])->name('lokasi.index');
        Route::post('/lokasi', [LocationController::class, 'store'])->name('lokasi.store');
        Route::put('/lokasi/{id}', [LocationController::class, 'update'])->name('lokasi.update');
        Route::delete('/lokasi/{id}', [LocationController::class, 'destroy'])->name('lokasi.destroy');
        
        Route::get('/kendaraan', [App\Http\Controllers\KendaraanController::class, 'index'])->name('kendaraan.index');
        Route::put('/kendaraan/{id}', [App\Http\Controllers\KendaraanController::class, 'update'])->name('kendaraan.update');
        Route::delete('/kendaraan/{id}', [App\Http\Controllers\KendaraanController::class, 'destroy'])->name('kendaraan.destroy');
        
        Route::get('/inbound', [InboundController::class, 'index'])->name('inbound.index');
        Route::post('/inbound', [InboundController::class, 'store'])->name('inbound.store');
        
        Route::get('/mutasi/scanner', [MutasiController::class, 'scanner'])->name('mutasi.scanner');
        Route::post('/mutasi/check', [MutasiController::class, 'check']);
        Route::post('/mutasi/process', [MutasiController::class, 'process']);
        
        // Pengguna
        Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
        Route::get('/pengguna/create', [UserController::class, 'create'])->name('pengguna.create');
        Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
        Route::get('/pengguna/{id}/edit', [UserController::class, 'edit'])->name('pengguna.edit');
        Route::put('/pengguna/{id}', [UserController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{id}', [UserController::class, 'destroy'])->name('pengguna.destroy');
    });
});
