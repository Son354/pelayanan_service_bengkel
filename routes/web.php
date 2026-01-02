<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\DetailNotaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Route untuk Dashboard (Semua Role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route untuk Profile (Semua Role)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('pegawai', PegawaiController::class);
    });

    // Route untuk Admin dan Gudang (Manajemen Sparepart full)
    Route::middleware('role:admin,gudang')->group(function () {
        Route::resource('sparepartdanjasa', 'App\\Http\\Controllers\\SparepartDanJasaController')->except(['index']);
    });

    // Route Read Sparepart untuk Operator (dan semua)
    Route::get('sparepartdanjasa', ['App\\Http\\Controllers\\SparepartDanJasaController', 'index'])->name('sparepartdanjasa.index');


    // Route untuk Admin dan Operator (Operasional Bengkel)
    Route::middleware('role:admin,operator')->group(function () {
        Route::resource('pemilik', PemilikController::class);
        Route::resource('kendaraan', KendaraanController::class);
        
        Route::resource('nota', NotaController::class)->parameters(['nota' => 'nota']);
        Route::get('nota/{nota}/print', [NotaController::class, 'print'])->name('nota.print');
        Route::patch('nota/{nota}/status', [NotaController::class, 'updateStatus'])->name('nota.updateStatus');

        Route::post('nota/{nota}/detail', [DetailNotaController::class, 'store'])->name('nota.detail.store');
        Route::patch('nota/{nota}/detail/{detail}', [DetailNotaController::class, 'update'])->name('nota.detail.update');
        Route::delete('nota/{nota}/detail/{detail}', [DetailNotaController::class, 'destroy'])->name('nota.detail.destroy');
    });
});


require __DIR__.'/auth.php';