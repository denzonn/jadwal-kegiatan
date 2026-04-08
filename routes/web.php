<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Update
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
    Route::post('/kegiatan', [BerandaController::class, 'store'])->name('kegiatan.store');
    Route::put('/kegiatan/{id}', [BerandaController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/{id}', [BerandaController::class, 'destroy'])->name('kegiatan.destroy');
    Route::post('/kegiatan/{id}/selesai', [BerandaController::class, 'selesai'])
        ->name('kegiatan.selesai');
});

require __DIR__ . '/auth.php';
