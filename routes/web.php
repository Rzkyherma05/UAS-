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
    // Komoditas CRUD
    Route::get('/komoditas', fn() => view('master', ['halaman' => 'komoditas', 'komoditasList' => Komoditas::withCount(['lahan', 'stokPanen'])->paginate(10)]))->name('komoditas.index');
    Route::get('/komoditas/tambah', fn() => view('master', ['halaman' => 'komoditas-form', 'komoditas' => new Komoditas()]))->name('komoditas.create');
    Route::post('/komoditas', function (\Illuminate\Http\Request $r) {
        Komoditas::create($r->validate(['nama' => 'required|string|max:100']));
        return redirect()->route('komoditas.index')->with('status', 'Komoditas ditambahkan.');
    })->name('komoditas.store');
    Route::get('/komoditas/{komoditas}/edit', fn(Komoditas $komoditas) => view('master', ['halaman' => 'komoditas-form', 'komoditas' => $komoditas]))->name('komoditas.edit');
    Route::put('/komoditas/{komoditas}', function (\Illuminate\Http\Request $r, Komoditas $komoditas) {
        $komoditas->update($r->validate(['nama' => 'required|string|max:100']));
        return redirect()->route('komoditas.index')->with('status', 'Komoditas diperbarui.');
    })->name('komoditas.update');
    Route::delete('/komoditas/{komoditas}', fn(Komoditas $komoditas) => tap($komoditas)->delete() ? redirect()->route('komoditas.index')->with('status', 'Komoditas dihapus.') : null)->name('komoditas.destroy');

    // Lahan CRUD
    Route::get('/lahan', fn() => view('master', ['halaman' => 'lahan', 'lahanList' => Lahan::with(['petani', 'komoditas'])->paginate(10)]))->name('lahan.index');
    Route::get('/lahan/tambah', fn() => view('master', ['halaman' => 'lahan-form', 'lahan' => new Lahan(), 'petaniList' => Petani::all(), 'komoditasList' => Komoditas::all()]))->name('lahan.create');
    Route::post('/lahan', function (\Illuminate\Http\Request $r) {
        Lahan::create($r->validate(['petani_id' => 'required', 'komoditas_id' => 'required', 'luas' => 'required|numeric|min:0.01']));
        return redirect()->route('lahan.index')->with('status', 'Data lahan ditambahkan.');
    })->name('lahan.store');
    Route::get('/lahan/{lahan}/edit', fn(Lahan $lahan) => view('master', ['halaman' => 'lahan-form', 'lahan' => $lahan, 'petaniList' => Petani::all(), 'komoditasList' => Komoditas::all()]))->name('lahan.edit');
    Route::put('/lahan/{lahan}', function (\Illuminate\Http\Request $r, Lahan $lahan) {
        $lahan->update($r->validate(['petani_id' => 'required', 'komoditas_id' => 'required', 'luas' => 'required|numeric|min:0.01']));
        return redirect()->route('lahan.index')->with('status', 'Data lahan diperbarui.');
    })->name('lahan.update');
    Route::delete('/lahan/{lahan}', fn(Lahan $lahan) => tap($lahan)->delete() ? redirect()->route('lahan.index')->with('status', 'Data lahan dihapus.') : null)->name('lahan.destroy');

    // Stok Panen CRUD
    Route::get('/stok-panen', fn() => view('master', ['halaman' => 'stok-panen', 'stokPanenList' => StokPanen::with(['petani', 'komoditas'])->paginate(10)]))->name('stok-panen.index');
    Route::get('/stok-panen/tambah', fn() => view('master', ['halaman' => 'stok-panen-form', 'stokPanen' => new StokPanen(), 'petaniList' => Petani::all(), 'komoditasList' => Komoditas::all()]))->name('stok-panen.create');
    Route::post('/stok-panen', function (\Illuminate\Http\Request $r) {
        StokPanen::create($r->validate(['petani_id' => 'required', 'komoditas_id' => 'required', 'jumlah' => 'required|numeric|min:0.01', 'tanggal_panen' => 'required|date']));
        return redirect()->route('stok-panen.index')->with('status', 'Stok panen ditambahkan.');
    })->name('stok-panen.store');
    Route::get('/stok-panen/{stokPanen}/edit', fn(StokPanen $stokPanen) => view('master', ['halaman' => 'stok-panen-form', 'stokPanen' => $stokPanen, 'petaniList' => Petani::all(), 'komoditasList' => Komoditas::all()]))->name('stok-panen.edit');
    Route::put('/stok-panen/{stokPanen}', function (\Illuminate\Http\Request $r, StokPanen $stokPanen) {
        $stokPanen->update($r->validate(['petani_id' => 'required', 'komoditas_id' => 'required', 'jumlah' => 'required|numeric|min:0.01', 'tanggal_panen' => 'required|date']));
        return redirect()->route('stok-panen.index')->with('status', 'Stok panen diperbarui.');
    })->name('stok-panen.update');
    Route::delete('/stok-panen/{stokPanen}', fn(StokPanen $stokPanen) => tap($stokPanen)->delete() ? redirect()->route('stok-panen.index')->with('status', 'Stok panen dihapus.') : null)->name('stok-panen.destroy');

    Route::get('/master-pengecer', fn() => view()->file(resource_path('views/master.pengecer.php')))->name('master.pengecer');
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
