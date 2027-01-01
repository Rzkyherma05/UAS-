<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;
use App\Http\Middleware\AuthSiPanen;

// Redirect root ke /beranda (jika belum login otomatis diarahkan ke /login)
Route::redirect('/', '/beranda');

// Halaman Login (GET saja — proses login lewat Axios ke POST /api/login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Halaman dalam bersama: Petugas & Pimpinan
Route::middleware(AuthSiPanen::class . ':petugas,pimpinan')->group(function () {
    Route::get('/beranda', [AuthController::class, 'beranda'])->name('beranda');
});

// Halaman dalam khusus Petugas
Route::middleware(AuthSiPanen::class . ':petugas')->group(function () {
    Route::get('/pesanan/tambah', [PesananController::class, 'create'])->name('pesanan.tambah');  
    Route::get('/master-pengecer', function () {
        return view('master.pengecer');
    })->name('master.pengecer');
    });