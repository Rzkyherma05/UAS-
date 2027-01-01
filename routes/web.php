<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\PengecerController;
use Illuminate\Support\Facades\DB;
use App\Http\Middleware\AuthSiPanen;
use App\Models\Petani;
use App\Models\Komoditas;
use App\Models\Lahan;
use App\Models\StokPanen;
use Illuminate\Http\Request;

// Redirect root ke /beranda (jika belum login otomatis diarahkan ke /login)
Route::redirect('/', '/beranda');

// Halaman Login (GET saja — proses login lewat Axios ke POST /api/login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Halaman dalam bersama: Petugas & Pimpinan
Route::middleware(AuthSiPanen::class . ':petugas,pimpinan')->group(function () {
    Route::get('/beranda', [AuthController::class, 'beranda'])->name('beranda');

    // Sementara: tampilkan langsung view anggota lain tanpa mengubah kodingan mereka
    Route::view('/armada', 'armada.index')->name('armada.index');

    // 1. PETANI (Daftar, Cari, Tambah, Ubah, Hapus)
    Route::get('/petani', fn () => redirect()->route('petani.index'));
    Route::get('/master-petani', function (Request $r) {
        $cari = $r->query('cari');
        $petaniList = Petani::when($cari, function ($q, $cari) {
            $q->where('id', $cari)
              ->orWhere('nama', 'like', "%{$cari}%")
              ->orWhere('desa', 'like', "%{$cari}%")
              ->orWhere('no_hp', 'like', "%{$cari}%");
        })->paginate(10)->withQueryString();
        return view('master', [
            'halaman' => 'petani',
            'petaniList' => $petaniList,
            'cari' => $cari,
        ]);
    })->name('petani.index');
    Route::get('/petani/tambah', function () {
        return view('master', [
            'halaman' => 'petani-form',
            'petani' => new Petani(),
        ]);
    })->name('petani.create');
    Route::post('/petani', function (Request $r) {
        $data = $r->validate([
            'nama' => 'required|string|max:100',
            'desa' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
        ]);
        Petani::create($data);
        return redirect()
            ->route('petani.index')
            ->with('status', 'Data petani berhasil ditambahkan.');
    })->name('petani.store');
    Route::get('/petani/{petani}/edit', function (Petani $petani) {
        return view('master', [
            'halaman' => 'petani-form',
            'petani' => $petani,
        ]);
    })->name('petani.edit');
    Route::put('/petani/{petani}', function (Request $r, Petani $petani) {
        $data = $r->validate([
            'nama' => 'required|string|max:100',
            'desa' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
        ]);
        $petani->update($data);
        return redirect()
            ->route('petani.index')
            ->with('status', 'Data petani berhasil diperbarui.');
    })->name('petani.update');
    Route::delete('/petani/{petani}', function (Petani $petani) {
        $petani->delete();
        return redirect()
            ->route('petani.index')
            ->with('status', 'Data petani berhasil dihapus.');
    })->name('petani.destroy');
    // 2. KOMODITAS
    Route::get('/komoditas', function () {
        return view('master', [
            'halaman' => 'komoditas',
            'komoditasList' => Komoditas::withCount(['lahan', 'stokPanen'])->paginate(10),
        ]);
    })->name('komoditas.index');
    Route::get('/komoditas/tambah', function () {
        return view('master', [
            'halaman' => 'komoditas-form',
            'komoditas' => new Komoditas(),
        ]);
    })->name('komoditas.create');
    Route::post('/komoditas', function (Request $r) {
        $data = $r->validate([
            'nama' => 'required|string|max:100',
        ]);
        Komoditas::create($data);
        return redirect()
            ->route('komoditas.index')
            ->with('status', 'Komoditas ditambahkan.');
    })->name('komoditas.store');
    Route::get('/komoditas/{komoditas}/edit', function (Komoditas $komoditas) {
        return view('master', [
            'halaman' => 'komoditas-form',
            'komoditas' => $komoditas,
        ]);
    })->name('komoditas.edit');
    Route::put('/komoditas/{komoditas}', function (Request $r, Komoditas $komoditas) {
        $data = $r->validate([
            'nama' => 'required|string|max:100',
        ]);
        $komoditas->update($data);
        return redirect()
            ->route('komoditas.index')
            ->with('status', 'Komoditas diperbarui.');
    })->name('komoditas.update');
    Route::delete('/komoditas/{komoditas}', function (Komoditas $komoditas) {
        $komoditas->delete();
        return redirect()
            ->route('komoditas.index')
            ->with('status', 'Komoditas dihapus.');
    })->name('komoditas.destroy');
    // 3. LAHAN
    Route::get('/lahan', function () {
        return view('master', [
            'halaman' => 'lahan',
            'lahanList' => Lahan::with(['petani', 'komoditas'])->paginate(10),
        ]);
    })->name('lahan.index');
    Route::get('/lahan/tambah', function () {
        return view('master', [
            'halaman' => 'lahan-form',
            'lahan' => new Lahan(),
            'petaniList' => Petani::all(),
            'komoditasList' => Komoditas::all(),
        ]);
    })->name('lahan.create');
    Route::post('/lahan', function (Request $r) {
        $data = $r->validate([
            'petani_id' => 'required',
            'komoditas_id' => 'required',
            'luas' => 'required|numeric|min:0.01',
        ]);
        Lahan::create($data);
        return redirect()
            ->route('lahan.index')
            ->with('status', 'Data lahan ditambahkan.');
    })->name('lahan.store');
    Route::get('/lahan/{lahan}/edit', function (Lahan $lahan) {
        return view('master', [
            'halaman' => 'lahan-form',
            'lahan' => $lahan,
            'petaniList' => Petani::all(),
            'komoditasList' => Komoditas::all(),
        ]);
    })->name('lahan.edit');
    Route::put('/lahan/{lahan}', function (Request $r, Lahan $lahan) {
        $data = $r->validate([
            'petani_id' => 'required',
            'komoditas_id' => 'required',
            'luas' => 'required|numeric|min:0.01',
        ]);
        $lahan->update($data);
        return redirect()
            ->route('lahan.index')
            ->with('status', 'Data lahan diperbarui.');
    })->name('lahan.update');
    Route::delete('/lahan/{lahan}', function (Lahan $lahan) {
        $lahan->delete();
        return redirect()
            ->route('lahan.index')
            ->with('status', 'Data lahan dihapus.');
    })->name('lahan.destroy');
    // 4. STOK PANEN
    Route::get('/stok-panen', function () {
        return view('master', [
            'halaman' => 'stok-panen',
            'stokPanenList' => StokPanen::with(['petani', 'komoditas'])->paginate(10),
        ]);
    })->name('stok-panen.index');
    Route::get('/stok-panen/tambah', function () {
        return view('master', [
            'halaman' => 'stok-panen-form',
            'stokPanen' => new StokPanen(),
            'petaniList' => Petani::all(),
            'komoditasList' => Komoditas::all(),
        ]);
    })->name('stok-panen.create');
    Route::post('/stok-panen', function (Request $r) {
        $data = $r->validate([
            'petani_id' => 'required',
            'komoditas_id' => 'required',
            'jumlah' => 'required|numeric|min:0.01',
            'tanggal_panen' => 'required|date',
        ]);
        StokPanen::create($data);
        return redirect()
            ->route('stok-panen.index')
            ->with('status', 'Stok panen ditambahkan.');
    })->name('stok-panen.store');
    Route::get('/stok-panen/{stokPanen}/edit', function (StokPanen $stokPanen) {
        return view('master', [
            'halaman' => 'stok-panen-form',
            'stokPanen' => $stokPanen,
            'petaniList' => Petani::all(),
            'komoditasList' => Komoditas::all(),
        ]);
    })->name('stok-panen.edit');
    Route::put('/stok-panen/{stokPanen}', function (Request $r, StokPanen $stokPanen) {
        $data = $r->validate([
            'petani_id' => 'required',
            'komoditas_id' => 'required',
            'jumlah' => 'required|numeric|min:0.01',
            'tanggal_panen' => 'required|date',
        ]);
        $stokPanen->update($data);
        return redirect()
            ->route('stok-panen.index')
            ->with('status', 'Stok panen diperbarui.');
    })->name('stok-panen.update');
    Route::delete('/stok-panen/{stokPanen}', function (StokPanen $stokPanen) {
        $stokPanen->delete();
        return redirect()
            ->route('stok-panen.index')
            ->with('status', 'Stok panen dihapus.');
    })->name('stok-panen.destroy');
    // Master Pengecer (halaman + endpoint data/ringkasan/CRUD)
    Route::get('/master-pengecer', fn () => view()->file(resource_path('views/master.pengecer.blade.php')))->name('master.pengecer');
    Route::get('/pengecer/data', [PengecerController::class, 'data'])->name('pengecer.data');
    Route::get('/pengecer/ringkasan', [PengecerController::class, 'ringkasan'])->name('pengecer.ringkasan');
    Route::post('/pengecer', [PengecerController::class, 'store'])->name('pengecer.store');
    Route::get('/pengecer/{pengecer}', [PengecerController::class, 'show'])->whereNumber('pengecer')->name('pengecer.show');
    Route::put('/pengecer/{pengecer}', [PengecerController::class, 'update'])->whereNumber('pengecer')->name('pengecer.update');
    Route::delete('/pengecer/{pengecer}', [PengecerController::class, 'destroy'])->whereNumber('pengecer')->name('pengecer.destroy');
    Route::get('/pengecer/{pengecer}/riwayat', [PengecerController::class, 'riwayat'])->whereNumber('pengecer')->name('pengecer.riwayat');

});

// Halaman dalam khusus Petugas
Route::middleware(AuthSiPanen::class . ':petugas')->group(function () {
    Route::get('/pesanan/tambah', [PesananController::class, 'create'])->name('pesanan.tambah');
});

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
    Route::get('/jadwal-pengiriman/tambah', function () {
    return view('jadwal.tambah', [
        'pesanan' => DB::table('pesanan')->whereNotIn('status', ['selesai', 'batal'])->orderByDesc('id')->get(),
        'kendaraan' => DB::table('kendaraan')->where('status', 'tersedia')->orderBy('plat_nomor')->get(),
        'kurir' => DB::table('kurir')->orderBy('nama')->get(),
    ]);
})->name('jadwal.tambah');

    Route::post('/jadwal-pengiriman', function (Request $r) {
    $data = $r->validate([
        'pesanan_id' => 'required|exists:pesanan,id',
        'kendaraan_id' => 'required|exists:kendaraan,id',
        'kurir_id' => 'required|exists:kurir,id',
        'tanggal' => 'required|date',
    ]);
    DB::table('jadwal_pengiriman')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
    return redirect()->route('jadwal.index');
})->name('jadwal.simpan'); 
    Route::post('/jadwal-pengiriman/{id}/selesai', function ($id) {
    DB::table('jadwal_pengiriman')->where('id', $id)->update(['status' => 'selesai', 'updated_at' => now()]);
    return response()->json(['success' => true]);
})->name('jadwal.selesai');
    Route::get('/armada/riwayat', function () {
    $riwayat = DB::table('jadwal_pengiriman')
        ->join('kendaraan', 'kendaraan.id', '=', 'jadwal_pengiriman.kendaraan_id')
        ->join('kurir', 'kurir.id', '=', 'jadwal_pengiriman.kurir_id')
        ->select(
            'jadwal_pengiriman.id',
            'jadwal_pengiriman.pesanan_id',
            'jadwal_pengiriman.tanggal',
            'kendaraan.plat_nomor',
            'kendaraan.jenis',
            'kurir.nama as nama_kurir'
        )
        ->where('jadwal_pengiriman.status', 'selesai')
        ->orderByDesc('jadwal_pengiriman.tanggal')
        ->get();
    return view('armada.riwayat', compact('riwayat'));
})->name('riwayat.index');
    Route::view('/pengiriman/catat', 'pengiriman.catat')->name('pengiriman.catat');

Route::get('/pengecer', fn () => view()->file(resource_path('views/master.pengecer.blade.php')));
