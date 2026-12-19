<?php

use App\Http\Controllers\SertifikatController;
use Illuminate\Support\Facades\Route;

// Dimuat dari routes/web.php:  require __DIR__.'/sertifikat.php';
// (supaya ikut grup middleware "web" untuk session dan CSRF)

// Publik, tanpa login: tujuan QR di PDF. URL-nya bertanda tangan (signed).
Route::get('/verifikasi/{application}', [SertifikatController::class, 'verifikasi'])
    ->middleware('signed')
    ->name('sertifikat.verifikasi');

Route::middleware('auth')->group(function () {
    // Mahasiswa
    Route::get('/sertifikat', [SertifikatController::class, 'index'])->name('sertifikat.index');
    Route::get('/sertifikat/{application}/lihat', [SertifikatController::class, 'lihat'])->name('sertifikat.lihat');
    Route::get('/sertifikat/{application}/unduh', [SertifikatController::class, 'unduh'])->name('sertifikat.unduh');

    // Staf lab
    Route::post('/staf/lamaran/{application}/selesai', [SertifikatController::class, 'tandaiSelesai'])->name('staf.selesai');
});
