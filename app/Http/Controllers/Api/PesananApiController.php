<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class PesananApiController extends Controller
{
   
private function labelFromRow(object $row, string $fallback): string
{
    foreach ([
        'nama_toko',
        'nama',
        'name',
        'nama_pengecer',
        'nama_petani',
        'nama_komoditas',
        'kode'
    ] as $col) {
        if (isset($row->{$col}) && $row->{$col} !== '') {
            return (string) $row->{$col};
        }
    }

    return $fallback;
}


    private function mapMaster(string $table): array
    {
        if (!Schema::hasTable($table)) {
            return [];
        }

        $rows = DB::table($table)->orderBy('id')->get();
        $result = [];
        foreach ($rows as $row) {
            $result[(int) $row->id] = $this->labelFromRow($row, ucfirst($table) . ' #' . $row->id);
        }
        return $result;
    }

    /**
     * GET /api/master
     * Mengambil opsi dropdown pengecer, petani, dan komoditas dari database.
     */
    public function master(): JsonResponse
    {
        $formatList = function (array $map): array {
            $out = [];
            foreach ($map as $id => $nama) {
                $out[] = ['id' => $id, 'nama' => $nama];
            }
            return $out;
        };

        return response()->json([
            'success' => true,
            'data'    => [
                'pengecer'  => $formatList($this->mapMaster('pengecer')),
                'petani'    => $formatList($this->mapMaster('petani')),
                'komoditas' => $formatList($this->mapMaster('komoditas')),
            ],
        ], 200);
    }

    /**
     * GET /api/ringkasan
     * Statistik langsung dari tabel database `pesanan`.
     */
    public function ringkasan(): JsonResponse
    {
        if (!Schema::hasTable('pesanan')) {
            return response()->json([
                'success' => true,
                'data'    => [
                    'total_pesanan' => 0,
                    'total_kg'      => 0,
                    'total_pengecer'=> 0,
                    'role'          => Auth::user()->role ?? 'petugas',
                ],
                'warning' => 'Tabel pesanan belum tersedia di database.',
            ], 200);
        }

        $totalPesanan  = DB::table('pesanan')->count();
        $totalKg       = (float) DB::table('pesanan')->sum('jumlah_pesan');
        $totalPengecer = DB::table('pesanan')->distinct('pengecer_id')->count('pengecer_id');

        return response()->json([
            'success' => true,
            'data'    => [
                'total_pesanan'  => $totalPesanan,
                'total_kg'       => round($totalKg, 2),
                'total_pengecer' => $totalPengecer,
                'role'           => Auth::user()->role ?? 'petugas',
            ],
        ], 200);
    }

    /**
     * GET /api/pesanan
     * Daftar pesanan dari tabel database `pesanan`.
     */
    public function index(): JsonResponse
    {
        if (!Schema::hasTable('pesanan')) {
            return response()->json([
                'success' => true,
                'data'    => [],
                'warning' => 'Tabel pesanan belum tersedia di database.',
            ], 200);
        }

        $pengecerMap  = $this->mapMaster('pengecer');
        $petaniMap    = $this->mapMaster('petani');
        $komoditasMap = $this->mapMaster('komoditas');

        $rows = DB::table('pesanan')->orderByDesc('id')->get();
        $items = [];

        foreach ($rows as $row) {
            $items[] = [
                'id'             => (int) $row->id,
                'kode'           => (string) $row->kode,
                'pengecer_id'    => (int) $row->pengecer_id,
                'pengecer_nama'  => $pengecerMap[(int) $row->pengecer_id] ?? ('Pengecer #' . $row->pengecer_id),
                'petani_id'      => (int) $row->petani_id,
                'petani_nama'    => $petaniMap[(int) $row->petani_id] ?? ('Petani #' . $row->petani_id),
                'komoditas_id'   => (int) $row->komoditas_id,
                'komoditas_nama' => $komoditasMap[(int) $row->komoditas_id] ?? ('Komoditas #' . $row->komoditas_id),
                'jumlah_pesan'   => (float) $row->jumlah_pesan,
                'tanggal_pesan'  => (string) $row->tanggal_pesan,
                'status'         => (string) $row->status,
            ];
        }

        return response()->json([
            'success' => true,
            'data'    => $items,
        ], 200);
    }

    /**
     * POST /api/pesanan
     * Khusus Petugas: simpan pesanan baru ke tabel database `pesanan`.
     */
    public function store(Request $request): JsonResponse
    {
        if (!Schema::hasTable('pesanan')) {
            return response()->json([
                'success' => false,
                'message' => 'Tabel pesanan belum dibuat. Jalankan php artisan migrate terlebih dahulu.',
            ], 500);
        }

        $validator = Validator::make($request->all(), [
            'pengecer_id'   => 'required|integer|exists:pengecer,id',
            'petani_id'     => 'required|integer|exists:petani,id',
            'komoditas_id'  => 'required|integer|exists:komoditas,id',
            'jumlah_pesan'  => 'required|numeric|min:0.01|max:999999999',
            'tanggal_pesan' => 'required|date',
            'status'        => 'nullable|in:baru,sebagian,selesai,batal',
        ], [
            'pengecer_id.required'   => 'Pengecer wajib dipilih.',
            'pengecer_id.exists'     => 'Data pengecer tidak ditemukan.',
            'petani_id.required'     => 'Petani wajib dipilih.',
            'petani_id.exists'       => 'Data petani tidak ditemukan.',
            'komoditas_id.required'  => 'Komoditas wajib dipilih.',
            'komoditas_id.exists'    => 'Data komoditas tidak ditemukan.',
            'jumlah_pesan.required'  => 'Jumlah pesan (kg) wajib diisi.',
            'jumlah_pesan.min'       => 'Jumlah pesan harus lebih dari 0.',
            'tanggal_pesan.required' => 'Tanggal pesan wajib diisi.',
            'status.in'              => 'Status tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Periksa kembali isian formulir Anda.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $nextNum = ((int) DB::table('pesanan')->max('id')) + 1;
        $kode = 'PSN-' . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
        while (DB::table('pesanan')->where('kode', $kode)->exists()) {
            $nextNum++;
            $kode = 'PSN-' . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
        }

        $now = now();
        $id = DB::table('pesanan')->insertGetId([
            'kode'          => $kode,
            'pengecer_id'   => (int) $validated['pengecer_id'],
            'petani_id'     => (int) $validated['petani_id'],
            'komoditas_id'  => (int) $validated['komoditas_id'],
            'jumlah_pesan'  => (float) $validated['jumlah_pesan'],
            'tanggal_pesan' => (string) $validated['tanggal_pesan'],
            'status'        => (string) ($validated['status'] ?? 'baru'),
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Pesanan {$kode} ({$validated['jumlah_pesan']} kg) berhasil disimpan ke database.",
            'data'    => ['id' => $id, 'kode' => $kode],
        ], 201);
    }

    /**
     * DELETE /api/pesanan/{id}
     * Khusus Petugas: hapus pesanan dari database berdasarkan ID.
     */
    public function destroy(int $id): JsonResponse
    {
        if (!Schema::hasTable('pesanan')) {
            return response()->json([
                'success' => false,
                'message' => 'Tabel pesanan belum tersedia.',
            ], 500);
        }

        $deleted = DB::table('pesanan')->where('id', $id)->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Data pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus dari database.',
        ], 200);
    }
}
