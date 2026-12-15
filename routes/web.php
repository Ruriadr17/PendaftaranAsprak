<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

//email berisi "admin" -> masuk admin, selain itu mahasiswa
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', function (Request $r) {
    $admin = str_contains(strtolower((string) $r->email), 'admin');
    return redirect()->route($admin ? 'admin.beranda' : 'mahasiswa.beranda');
})->name('masuk');

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::view('/beranda', 'mahasiswa.beranda')->name('beranda');
    Route::view('/ketersediaan', 'ketersediaan')->name('ketersediaan');
    Route::view('/ajukan', 'mahasiswa.ajukan')->name('ajukan');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/beranda', 'admin.beranda')->name('beranda');
    Route::view('/ketersediaan', 'ketersediaan')->name('ketersediaan');
    Route::view('/persetujuan', 'admin.persetujuan')->name('persetujuan');
});
