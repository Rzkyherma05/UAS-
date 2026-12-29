<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PesananApiController;
use App\Http\Middleware\AuthSiPanen;

/*
|--------------------------------------------------------------------------
| SiPanen REST API Routes (Database MySQL)
|--------------------------------------------------------------------------
| Menggunakan middleware 'web' agar session Laravel (Auth::attempt) dan
| CSRF token sinkron langsung saat dipanggil lewat Axios.
*/
Route::middleware(['web'])->group(function () {
    // Autentikasi publik
    Route::post('/login', [AuthApiController::class, 'login'])->name('api.login');

    // Endpoint terproteksi (Petugas & Pimpinan)
    Route::middleware(AuthSiPanen::class . ':petugas,pimpinan')->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.logout');
        Route::get('/me', [AuthApiController::class, 'me'])->name('api.me');

        Route::get('/ringkasan', [PesananApiController::class, 'ringkasan'])->name('api.ringkasan');
        Route::get('/pesanan', [PesananApiController::class, 'index'])->name('api.pesanan.index');
        Route::get('/master', [PesananApiController::class, 'master'])->name('api.master');
    });

    // Endpoint khusus Petugas (tambah & hapus pesanan)
    Route::middleware(AuthSiPanen::class . ':petugas')->group(function () {
        Route::post('/pesanan', [PesananApiController::class, 'store'])->name('api.pesanan.store');
        Route::delete('/pesanan/{id}', [PesananApiController::class, 'destroy'])
            ->whereNumber('id')
            ->name('api.pesanan.destroy');
    });
});
