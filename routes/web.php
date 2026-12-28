<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/beranda');
Route::get('/login', fn () => view('login'))->middleware('guest')->name('login');

Route::middleware(['auth', 'peran:petugas,pimpinan'])->group(function () {
    Route::view('/beranda', 'beranda')->name('beranda');
});
Route::middleware(['auth', 'peran:petugas'])->group(function () {
    Route::view('/pesanan/tambah', 'pesanan.tambah');
});
