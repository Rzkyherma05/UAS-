<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Otomatis berawalan /api. Grup 'web' dipasang agar sesi login bisa dipakai oleh Axios.
Route::post('/login', [AuthController::class, 'login'])->middleware('web');

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
