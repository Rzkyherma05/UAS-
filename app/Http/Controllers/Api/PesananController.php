<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    /** GET /api/pesanan/pilihan/{jenis} : isi dropdown dari tabel teman */
    public function pilihan(string $jenis)
    {
        $urut = ['pengecer' => 'nama_toko', 'petani' => 'nama', 'komoditas' => 'nama'];
        abort_unless(isset($urut[$jenis]), 404);

        return response()->json(DB::table($jenis)->orderBy($urut[$jenis])->get());
    }

    /** POST /api/pesanan */
    public function store(Request $r)
    {
        $data = $r->validate([
            'pengecer_id'   => ['required', 'exists:pengecer,id'],
            'petani_id'     => ['required', 'exists:petani,id'],
            'komoditas_id'  => ['required', 'exists:komoditas,id'],
            'jumlah_pesan'  => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'tanggal_pesan' => ['required', 'date'],
        ]);

        // Kode dibuat dari id supaya tidak pernah kembar, contoh: PSN-0007
        $pesanan = DB::transaction(function () use ($data) {
            $p = Pesanan::create($data + ['kode' => (string) Str::uuid(), 'status' => 'baru']);
            $p->update(['kode' => 'PSN-' . str_pad($p->id, 4, '0', STR_PAD_LEFT)]);

            return $p;
        });

        return response()->json([
            'message' => "Pesanan {$pesanan->kode} tersimpan.",
            'data'    => $pesanan,
        ], 201);
    }
}
