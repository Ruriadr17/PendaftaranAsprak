<?php

use App\Http\Controllers\SertifikatController;
use Illuminate\Support\Facades\Route;


// Publik, tanpa login: tujuan QR di PDF. URL-nya bertanda tangan (signed).
Route::get('/verifikasi/{application}', [SertifikatController::class, 'verifikasi'])
    ->middleware('signed')
    ->name('sertifikat.verifikasi');

// Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/sertifikat', [SertifikatController::class, 'index'])->name('sertifikat.index');
});

// Pemilik sertifikat atau staf lab (dicek di controller)
Route::middleware('auth')->group(function () {
    Route::get('/sertifikat/{application}/lihat', [SertifikatController::class, 'lihat'])->name('sertifikat.lihat');
    Route::get('/sertifikat/{application}/unduh', [SertifikatController::class, 'unduh'])->name('sertifikat.unduh');
});

// Staf lab
Route::middleware(['auth', 'role:admin_lab'])->prefix('staf')->group(function () {
    Route::get('/sertifikat', [SertifikatController::class, 'staf'])->name('staf.sertifikat.index');
    Route::post('/lamaran/{application}/selesai', [SertifikatController::class, 'tandaiSelesai'])->name('staf.selesai');
});
