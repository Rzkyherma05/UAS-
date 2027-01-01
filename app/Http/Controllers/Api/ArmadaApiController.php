<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ArmadaApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['success' => true, 'data' => DB::table('armada')->orderByDesc('id')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validasi($request);
        DB::table('armada')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return response()->json(['success' => true, 'message' => "Armada {$data['plat_nomor']} disimpan."], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        abort_unless(DB::table('armada')->where('id', $id)->exists(), 404, 'Armada tidak ditemukan.');
        $data = $this->validasi($request, $id);
        DB::table('armada')->where('id', $id)->update($data + ['updated_at' => now()]);

        return response()->json(['success' => true, 'message' => "Armada {$data['plat_nomor']} diperbarui."]);
    }

    public function destroy(int $id): JsonResponse
    {
        abort_unless(DB::table('armada')->where('id', $id)->delete(), 404, 'Armada tidak ditemukan.');

        return response()->json(['success' => true, 'message' => 'Armada dihapus.']);
    }

        public function jadwal(): JsonResponse
    {
        $data = DB::table('jadwal_pengiriman')
            ->join('kendaraan', 'kendaraan.id', '=', 'jadwal_pengiriman.kendaraan_id')
            ->join('kurir', 'kurir.id', '=', 'jadwal_pengiriman.kurir_id')
            ->select(
                'jadwal_pengiriman.id',
                'jadwal_pengiriman.pesanan_id',
                'jadwal_pengiriman.tanggal',
                'jadwal_pengiriman.status',
                'kendaraan.plat_nomor',
                'kendaraan.jenis',
                'kurir.nama as nama_kurir'
            )
            ->orderByDesc('jadwal_pengiriman.tanggal')
            ->get();

        return response()->json(['success' => true, 'data' => $data]);
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $request->merge(['plat_nomor' => strtoupper(trim((string) $request->input('plat_nomor')))]);

        return $request->validate([
            'plat_nomor'   => ['required', 'max:15', Rule::unique('armada', 'plat_nomor')->ignore($id)],
            'jenis'        => 'required|string|max:40',
            'nama_sopir'   => 'required|string|max:80',
            'kapasitas_kg' => 'required|numeric|min:1|max:999999',
            'status'       => 'required|in:tersedia,dipakai,perawatan',
        ], [
            'required'          => 'Kolom :attribute wajib diisi.',
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar.',
        ]);
    }
}
