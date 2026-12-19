<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Mahasiswa\LowonganController as MhsLowongan;
use App\Http\Controllers\Staf\LowonganController as StafLowongan;
use App\Http\Controllers\Mahasiswa\LamaranController;
use App\Http\Controllers\Mahasiswa\StatusController;
use App\Http\Controllers\Staf\BerkasController;
use App\Http\Controllers\Dosen\SeleksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::view('/beranda', 'beranda')->name('beranda');
});

Route::middleware(['auth', 'role:admin_lab'])->prefix('staf')->name('staf.')->group(function () {
    Route::get('lowongan', [StafLowongan::class, 'index'])->name('lowongan.index');
    Route::post('lowongan', [StafLowongan::class, 'store'])->name('lowongan.store');
    Route::get('lowongan/{lowongan}/ubah', [StafLowongan::class, 'edit'])->name('lowongan.edit');
    Route::put('lowongan/{lowongan}', [StafLowongan::class, 'update'])->name('lowongan.update');
    Route::patch('lowongan/{lowongan}/tutup', [StafLowongan::class, 'tutup'])->name('lowongan.tutup');
    Route::get('berkas', [BerkasController::class, 'index'])->name('berkas.index');
    Route::patch('berkas/{application}/teruskan', [BerkasController::class, 'teruskan'])->name('berkas.teruskan');
    Route::patch('berkas/{application}/revisi', [BerkasController::class, 'revisi'])->name('berkas.revisi');
    Route::get('berkas/dokumen/{document}', [BerkasController::class, 'unduh'])->name('berkas.unduh');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/lowongan', [MhsLowongan::class, 'index'])->name('mahasiswa.lowongan');
    Route::get('/lowongan/{lowongan}/daftar', [LamaranController::class, 'create'])->name('mahasiswa.lamaran.create');
    Route::post('/lowongan/{lowongan}/daftar', [LamaranController::class, 'store'])->name('mahasiswa.lamaran.store');
    Route::get('/status', [StatusController::class, 'index'])->name('mahasiswa.status');
    Route::get('/lamaran/{application}/revisi', [LamaranController::class, 'edit'])->name('mahasiswa.lamaran.edit');
    Route::put('/lamaran/{application}', [LamaranController::class, 'update'])->name('mahasiswa.lamaran.update');
});

Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('seleksi', [SeleksiController::class, 'index'])->name('seleksi.index');
    Route::get('seleksi/{lowongan}', [SeleksiController::class, 'show'])->name('seleksi.show');
    Route::patch('seleksi/{lowongan}/link', [SeleksiController::class, 'simpanLink'])->name('seleksi.link');
    Route::patch('lamaran/{application}/nilai', [SeleksiController::class, 'nilai'])->name('seleksi.nilai');
    Route::patch('lamaran/{application}/keputusan', [SeleksiController::class, 'keputusan'])->name('seleksi.keputusan');
    Route::get('dokumen/{document}', [SeleksiController::class, 'dokumen'])->name('seleksi.dokumen');
});

require __DIR__.'/sertifikat.php';
