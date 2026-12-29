<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PesananApiController;
use App\Http\Middleware\AuthSiPanen;

/*
|--------------------------------------------------------------------------
| SiPanen REST API Routes
|--------------------------------------------------------------------------
| Middleware 'web' dipasang agar endpoint API memakai session & CSRF token
| yang sama dengan halaman Blade saat dipanggil lewat Axios (same-origin),
| tanpa perlu menginstal Sanctum atau mengubah bootstrap/app.php.
*/
Route::middleware(['web'])->group(function () {
    // Autentikasi publik
    Route::post('/login', [AuthApiController::class, 'login'])->name('api.login');

    // Endpoint terproteksi (Petugas & Pemimpin)
    Route::middleware(AuthSiPanen::class)->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.logout');
        Route::get('/me', [AuthApiController::class, 'me'])->name('api.me');

        // Ringkasan & daftar pesanan (bisa dipantau kedua peran)
        Route::get('/ringkasan', [PesananApiController::class, 'ringkasan'])->name('api.ringkasan');
        Route::get('/pesanan', [PesananApiController::class, 'index'])->name('api.pesanan.index');
    });

    // Endpoint khusus Petugas (tambah & hapus pesanan)
    Route::middleware(AuthSiPanen::class . ':petugas')->group(function () {
        Route::post('/pesanan', [PesananApiController::class, 'store'])->name('api.pesanan.store');
        Route::delete('/pesanan/{id}', [PesananApiController::class, 'destroy'])
            ->whereNumber('id')
            ->name('api.pesanan.destroy');
    });
});
