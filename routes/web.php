<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminKriteriaController;
use App\Http\Controllers\AdminVarietasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CalculationController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Kriteria (CRUD)
    Route::get('/kriteria', [AdminKriteriaController::class, 'index'])->name('admin.kriteria.index');
    Route::post('/kriteria', [AdminKriteriaController::class, 'store'])->name('admin.kriteria.store');
    Route::put('/kriteria/{kriteria}', [AdminKriteriaController::class, 'update'])->name('admin.kriteria.update');
    Route::post('/kriteria/{kriteria}/toggle', [AdminKriteriaController::class, 'toggleStatus'])->name('admin.kriteria.toggle');

    // Varietas Padi (CRUD)
    Route::get('/varietas', [AdminVarietasController::class, 'index'])->name('admin.varietas.index');
    Route::post('/varietas', [AdminVarietasController::class, 'store'])->name('admin.varietas.store');
    Route::put('/varietas/{varieta}', [AdminVarietasController::class, 'update'])->name('admin.varietas.update');
    Route::post('/varietas/{varieta}/toggle', [AdminVarietasController::class, 'toggleStatus'])->name('admin.varietas.toggle');

    // Nilai Alternatif
    Route::get('/nilai', [AdminController::class, 'nilai'])->name('admin.nilai');
    Route::post('/nilai/save', [AdminController::class, 'saveNilai']);
    
    // Kelola AHP
    Route::get('/ahp', [AdminController::class, 'kelolaAhp'])->name('admin.ahp');
    Route::post('/ahp/save', [AdminController::class, 'saveAhp'])->name('admin.ahp.save');
});

// User Routes
Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    
    // Calculation Flow
    Route::get('/hitung', [CalculationController::class, 'index'])->name('user.hitung');
    Route::post('/hitung', [CalculationController::class, 'processMOORA'])->name('user.hitung.moora');

    // Cara Kerja Sistem (Panduan)
    Route::get('/panduan', [UserController::class, 'panduan'])->name('user.panduan');

    // Riwayat Konsultasi
    Route::get('/riwayat', [UserController::class, 'riwayat'])->name('user.riwayat');
    Route::delete('/riwayat/clear', [UserController::class, 'clearRiwayat'])->name('user.riwayat.clear');
    Route::delete('/riwayat/{id}', [UserController::class, 'deleteRiwayat'])->name('user.riwayat.delete');
});

// Results (Both Admin & User can access if authorized)
Route::middleware(['auth'])->prefix('user')->group(function () {
    Route::get('/hasil/{id}', [CalculationController::class, 'showResult'])->name('user.hasil');
    Route::get('/hasil/{id}/pdf', [CalculationController::class, 'exportPdf'])->name('user.hasil.pdf');
});
