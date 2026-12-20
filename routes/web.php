<?php

use App\Http\Controllers\BapController;
use App\Http\Controllers\RekapDosenController;
use App\Http\Controllers\HonorStafController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // 1. Mahasiswa / Asprak (Fitur 8)
    Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/bap', [BapController::class, 'index'])->name('bap.index');
        Route::post('/bap', [BapController::class, 'store'])->name('bap.store');
        Route::post('/bap/ajukan-rekap', [BapController::class, 'ajukanRekap'])->name('bap.ajukan');
    });

    // 2. Dosen (Fitur 10)
    Route::prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/rekap', [RekapDosenController::class, 'index'])->name('rekap.index');
        Route::post('/rekap/tandatangani', [RekapDosenController::class, 'tandatangani'])->name('rekap.ttd');
    });

    // 3. Staf Lab (Fitur 9 & 11)
    Route::prefix('staf')->name('staf.')->group(function () {
        Route::get('/honor', [HonorStafController::class, 'index'])->name('honor.index');
        Route::post('/honor/tarif', [HonorStafController::class, 'simpanTarif'])->name('honor.tarif');
        Route::get('/honor/export-excel', [HonorStafController::class, 'exportExcel'])->name('honor.excel');
        Route::post('/honor/{id}/tandai-selesai', [HonorStafController::class, 'tandaiSelesai'])->name('honor.selesai');
        Route::get('/honor/{id}/pdf', [HonorStafController::class, 'cetakPdf'])->name('honor.pdf');
    });
});
