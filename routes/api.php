<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\KendaraanApiController;
use App\Http\Controllers\Api\KurirApiController;
use App\Http\Controllers\Api\PesananApiController;
use App\Http\Middleware\AuthSiPanen;
use App\Http\Controllers\Api\ArmadaApiController;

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

        Route::get('/kendaraan', [KendaraanApiController::class, 'index'])->name('api.kendaraan.index');
        Route::get('/kendaraan/tersedia', [KendaraanApiController::class, 'tersedia'])->name('api.kendaraan.tersedia');
        Route::get('/kurir', [KurirApiController::class, 'index'])->name('api.kurir.index');
        Route::get('/jadwal-pengiriman', [ArmadaApiController::class, 'jadwal'])->name('api.jadwal.index');
    });

    // Endpoint khusus Petugas (tambah & hapus pesanan)
    Route::middleware(AuthSiPanen::class . ':petugas')->group(function () {
        Route::post('/pesanan', [PesananApiController::class, 'store'])->name('api.pesanan.store');
        Route::delete('/pesanan/{id}', [PesananApiController::class, 'destroy'])
            ->whereNumber('id')
            ->name('api.pesanan.destroy');

        Route::get('/kendaraan/pilihan', [KurirApiController::class, 'pilihanKendaraan'])->name('api.kendaraan.pilihan');
        Route::post('/kendaraan', [KendaraanApiController::class, 'store'])->name('api.kendaraan.store');
        
        Route::post('/kurir', [KurirApiController::class, 'store'])->name('api.kurir.store');
        Route::put('/kendaraan/{id}', [KendaraanApiController::class, 'update'])->whereNumber('id')->name('api.kendaraan.update');
        Route::delete('/kendaraan/{id}', [KendaraanApiController::class, 'destroy'])->whereNumber('id')->name('api.kendaraan.destroy');
        Route::get('/armada', [ArmadaApiController::class, 'index'])->name('api.armada.index');
        Route::post('/armada', [ArmadaApiController::class, 'store']);
        Route::put('/armada/{id}', [ArmadaApiController::class, 'update'])->whereNumber('id');
        Route::delete('/armada/{id}', [ArmadaApiController::class, 'destroy'])->whereNumber('id');
        Route::get('/pengiriman/form', [\App\Http\Controllers\Api\PengirimanApiController::class, 'form']);
        Route::post('/pengiriman', [\App\Http\Controllers\Api\PengirimanApiController::class, 'store']);
       
        });

 }); 
