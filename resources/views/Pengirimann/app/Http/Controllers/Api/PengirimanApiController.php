<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\LogPenolakan;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\Petani;
use App\Models\StokPanen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengirimanApiController extends Controller
{
    /** Pilihan pesanan (beserta sisa dan stok) dan kendaraan untuk form. */
    public function form(): JsonResponse
    {
        $pesanan = DB::table('pesanan')
            ->join('petani', 'petani.id', '=', 'pesanan.petani_id')
            ->join('komoditas', 'komoditas.id', '=', 'pesanan.komoditas_id')
            ->orderByDesc('pesanan.id')
            ->get(['pesanan.*', 'petani.nama as petani', 'komoditas.nama as komoditas'])
            ->map(fn ($p) => [
                'id' => $p->id,
                'kode' => $p->kode,
                'petani' => $p->petani,
                'komoditas' => $p->komoditas,
                'status' => $p->status,
                'sisa' => $this->sisaPesanan($p),
                'stok' => $this->stokTersedia($p->petani_id, $p->komoditas_id),
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'pesanan' => $pesanan,
                'kendaraan' => Kendaraan::orderBy('plat_nomor')
                    ->get(['id', 'plat_nomor', 'jenis', 'kapasitas_kg', 'status']),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pesanan_id' => 'required|integer|exists:pesanan,id',
            'kendaraan_id' => 'required|integer|exists:kendaraan,id',
            'jumlah_kirim' => 'required|numeric|decimal:0,2|min:0.01|max:999999999',
            'tanggal_kirim' => 'required|date',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'exists' => 'Data :attribute tidak ditemukan.',
            'decimal' => 'Jumlah maksimal dua angka di belakang koma.',
            'min' => 'Jumlah kirim harus lebih dari 0.',
        ]);

        return DB::transaction(function () use ($data) {
            $pesanan = Pesanan::lockForUpdate()->findOrFail($data['pesanan_id']);
            // Kunci petani agar dua pengiriman bersamaan tidak memakai stok yang sama.
            Petani::lockForUpdate()->find($pesanan->petani_id);
            $kendaraan = Kendaraan::findOrFail($data['kendaraan_id']);

            $jumlah = round((float) $data['jumlah_kirim'], 2);
            $sisa = $this->sisaPesanan($pesanan);
            $stok = $this->stokTersedia($pesanan->petani_id, $pesanan->komoditas_id);

            $alasan = [];
            if (in_array($pesanan->status, ['batal', 'selesai'], true)) {
                $alasan[] = "Pesanan sudah {$pesanan->status}";
            } else {
                if ($jumlah > $sisa) {
                    $alasan[] = "Melebihi sisa pesanan ({$sisa} kg)";
                }
                if ($jumlah > $stok) {
                    $alasan[] = "Melebihi stok petani ({$stok} kg)";
                }
                if ($jumlah > $kendaraan->kapasitas_kg) {
                    $alasan[] = "Melebihi kapasitas kendaraan ({$kendaraan->kapasitas_kg} kg)";
                }
            }

            // Ditolak: hanya menambah log. Jangan lempar exception, nanti log ikut di-rollback.
            if ($alasan) {
                $teks = implode('; ', $alasan);
                LogPenolakan::create([
                    'pesanan_id' => $pesanan->id,
                    'jumlah_diminta' => $jumlah,
                    'alasan' => $teks,
                ]);

                return response()->json(['success' => false, 'message' => "Pengiriman ditolak. {$teks}."], 422);
            }

            Pengiriman::create($data + ['status' => 'dikirim']);
            $pesanan->update(['status' => $jumlah >= $sisa ? 'selesai' : 'sebagian']);

            return response()->json([
                'success' => true,
                'message' => "Pengiriman {$jumlah} kg untuk {$pesanan->kode} tercatat.",
            ], 201);
        });
    }

    private function sisaPesanan(object $pesanan): float
    {
        $terkirim = Pengiriman::where('pesanan_id', $pesanan->id)->sum('jumlah_kirim');

        return max(0, round($pesanan->jumlah_pesan - $terkirim, 2));
    }

    /** Stok = total panen dikurangi yang sudah dikirim. Baris stok_panen tidak diubah. */
    private function stokTersedia(int $petaniId, int $komoditasId): float
    {
        $panen = StokPanen::where('petani_id', $petaniId)
            ->where('komoditas_id', $komoditasId)
            ->sum('jumlah');

        $keluar = DB::table('pengiriman')
            ->join('pesanan', 'pesanan.id', '=', 'pengiriman.pesanan_id')
            ->where('pesanan.petani_id', $petaniId)
            ->where('pesanan.komoditas_id', $komoditasId)
            ->sum('pengiriman.jumlah_kirim');

        return max(0, round($panen - $keluar, 2));
    }
}
