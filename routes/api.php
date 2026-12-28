<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PesananController;

// Otomatis berawalan /api. Grup 'web' dipasang agar sesi login bisa dipakai oleh Axios.
Route::post('/login', [AuthController::class, 'login'])->middleware('web');

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware(['web', 'auth', 'peran:petugas'])->group(function () {
    Route::get('/pesanan/pilihan/{jenis}', [PesananController::class, 'pilihan']);
    Route::post('/pesanan', [PesananController::class, 'store']);
});