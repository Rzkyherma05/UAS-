<?php

namespace App\Http\Controllers;

use App\Models\Pengecer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PengecerController extends Controller
{
    public function data(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $wilayah = trim((string) $request->query('wilayah', ''));

        $query = Pengecer::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_toko', 'like', "%{$search}%")
                        ->orWhere('pemilik', 'like', "%{$search}%")
                        ->orWhere('wilayah', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->when($wilayah !== '', fn ($q) => $q->where('wilayah', $wilayah))
            ->orderBy('nama_toko');

        $wilayahList = Pengecer::query()
            ->select('wilayah')
            ->distinct()
            ->orderBy('wilayah')
            ->pluck('wilayah');

        return response()->json([
            'data' => $query->get(),
            'wilayah_list' => $wilayahList,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:120',
            'pemilik' => 'required|string|max:100',
            'wilayah' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
        ]);

        $pengecer = Pengecer::create($validated);

        return response()->json($pengecer, 201);
    }

    public function show(Pengecer $pengecer): JsonResponse
    {
        return response()->json($pengecer);
    }

    public function update(Request $request, Pengecer $pengecer): JsonResponse
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:120',
            'pemilik' => 'required|string|max:100',
            'wilayah' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
        ]);

        $pengecer->update($validated);

        return response()->json($pengecer);
    }

    public function destroy(Pengecer $pengecer): JsonResponse
    {
        if (Schema::hasTable('pesanan') && DB::table('pesanan')->where('pengecer_id', $pengecer->id)->exists()) {
            return response()->json([
                'message' => 'Pengecer tidak dapat dihapus karena masih memiliki pesanan.',
            ], 422);
        }

        $pengecer->delete();

        return response()->json(['message' => 'Pengecer berhasil dihapus.']);
    }

    public function riwayat(Pengecer $pengecer): JsonResponse
    {
        $pesanan = Schema::hasTable('pesanan')
            ? DB::table('pesanan')
                ->where('pengecer_id', $pengecer->id)
                ->orderByDesc('tanggal_pesan')
                ->get(['id', 'kode', 'jumlah_pesan', 'tanggal_pesan', 'status'])
            : collect();

        return response()->json([
            'pengecer' => $pengecer,
            'pesanan' => $pesanan,
            'catatan' => $pesanan->isEmpty() ? 'Belum ada riwayat pesanan.' : null,
        ]);
    }

    public function ringkasan(): JsonResponse
    {
        $rows = Pengecer::query()->orderBy('nama_toko')->get()->map(function (Pengecer $p) {
            $totalPesanan = 0;
            $totalKgDipesan = 0.0;
            $totalKgTerkirim = 0.0;

            if (Schema::hasTable('pesanan')) {
                $pesananIds = DB::table('pesanan')
                    ->where('pengecer_id', $p->id)
                    ->pluck('id');

                $totalPesanan = $pesananIds->count();
                $totalKgDipesan = (float) DB::table('pesanan')
                    ->where('pengecer_id', $p->id)
                    ->sum('jumlah_pesan');

                if ($totalPesanan > 0 && Schema::hasTable('pengiriman')) {
                    $totalKgTerkirim = (float) DB::table('pengiriman')
                        ->whereIn('pesanan_id', $pesananIds)
                        ->sum('jumlah_kirim');
                }
            }

            $sisa = max(0, $totalKgDipesan - $totalKgTerkirim);
            $persentase = $totalKgDipesan > 0 ? round(($totalKgTerkirim / $totalKgDipesan) * 100, 1) : 0;

            return [
                'id' => $p->id,
                'nama_toko' => $p->nama_toko,
                'wilayah' => $p->wilayah,
                'total_pesanan' => $totalPesanan,
                'total_kg_dipesan' => $totalKgDipesan,
                'total_kg_terkirim' => $totalKgTerkirim,
                'sisa_kg' => $sisa,
                'persentase' => $persentase,
            ];
        });

        return response()->json($rows);
    }
}
