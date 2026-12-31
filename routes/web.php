<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\PesananController;
use App\Http\Middleware\AuthSiPanen;
use App\Models\Petani;
use App\Models\Komoditas;
use App\Models\Lahan;
use App\Models\StokPanen;

// Redirect root ke /beranda (jika belum login otomatis diarahkan ke /login)
Route::redirect('/', '/beranda');

// Halaman Login (GET saja — proses login lewat Axios ke POST /api/login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Halaman dalam bersama: Petugas & Pimpinan
Route::middleware(AuthSiPanen::class . ':petugas,pimpinan')->group(function () {
    Route::get('/beranda', [AuthController::class, 'beranda'])->name('beranda');

    // Sementara: tampilkan langsung view anggota lain tanpa mengubah kodingan mereka
    Route::view('/armada', 'armada.index')->name('armada.index');    
    
    Route::get('/master-petani', function () {
    return view('master', [
        'halaman' => 'petani',
        'petaniList' => Petani::paginate(10),
        'cari' => request('cari', ''),
    ]);
})->name('master.petani');
Route::get('/petani', function () {
    return view('master', [
        'halaman' => 'petani',
        'petaniList' => Petani::paginate(10),
        'cari' => request('cari', ''),
    ]);
})->name('petani.index');
Route::get('/petani/tambah', function () {
     return view('master', [
         'halaman' => 'petani-form',
         'petani' => new Petani(),
     ]);
 })->name('petani.create');
 Route::get('/petani/{petani}/edit', function (Petani $petani) {
     return view('master', [
         'halaman' => 'petani-form',
         'petani' => $petani,
     ]);
 })->name('petani.edit');
 Route::delete('/petani/{petani}', function (Petani $petani) {
    $petani->delete();
    return redirect()->route('petani.index')->with('status', 'Data petani berhasil dihapus.');
 })->name('petani.destroy');
 // Tab Navigasi Master Lainnya
    Route::get('/master-komoditas', function () {
        return view('master', [
            'halaman' => 'komoditas',
            'komoditas' => Komoditas::all(),
        ]);
 })->name('komoditas.index');
 Route::get('/lahan', function () {
     return view('master', [
         'halaman' => 'lahan',
         'lahan' => Lahan::all(),
     ]);
 })->name('lahan.index');
    Route::get('/stok-panen', function () {
        return view('master', [
            'halaman' => 'stok-panen',
            'stokPanen' => StokPanen::all(),
        ]);
 })->name('stok-panen.index');
 Route::get('/master-pengecer', fn () => view()->file(resource_path('views/master.pengecer.php')))->name('master.pengecer');
});

// Halaman dalam khusus Petugas
Route::middleware(AuthSiPanen::class . ':petugas')->group(function () {
    Route::get('/pesanan/tambah', [PesananController::class, 'create'])->name('pesanan.tambah');
Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.daftar');
Route::get('/pesanan/berjalan', [PesananController::class, 'berjalan'])->name('pesanan.berjalan');
Route::get('/pesanan/selesai', [PesananController::class, 'selesai'])->name('pesanan.selesai');
Route::get('/pesanan/dibatalkan', [PesananController::class, 'dibatalkan'])->name('pesanan.dibatalkan');
Route::get('/pesanan/cari', [PesananController::class, 'cari'])->name('pesanan.cari');



    Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
    Route::get('/kendaraan/tersedia', [KendaraanController::class, 'tersedia'])->name('kendaraan.tersedia');
    Route::get('/kendaraan/tambah', [KendaraanController::class, 'create'])->name('kendaraan.tambah');

    Route::get('/kurir', [KurirController::class, 'index'])->name('kurir.index');
    Route::get('/kurir/tambah', [KurirController::class, 'create'])->name('kurir.tambah');
    Route::view('/jadwal-pengiriman', 'jadwal.index')->name('jadwal.index');
});
Route::view('/pengecer', 'master.pengecer');
