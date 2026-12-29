<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;
use App\Http\Middleware\AuthSiPanen;

// Redirect root ke /beranda (tamu otomatis diarahkan ke /login oleh AuthSiPanen)
Route::redirect('/', '/beranda');

// Halaman Login (GET saja — proses login lewat Axios ke POST /api/login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Halaman dalam bersama: Petugas & Pemimpin
Route::middleware(AuthSiPanen::class)->group(function () {
    Route::get('/beranda', [AuthController::class, 'beranda'])->name('beranda');
});

// Halaman dalam khusus Petugas (GET saja — simpan/hapus lewat Axios ke /api/pesanan)
Route::middleware(AuthSiPanen::class . ':petugas')->group(function () {
    Route::get('/pesanan/tambah', [PesananController::class, 'create'])->name('pesanan.tambah');
});
