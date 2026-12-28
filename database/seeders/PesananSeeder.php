<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        $pengecer = DB::table('pengecer')->value('id');
        $petani = DB::table('petani')->value('id');
        $komoditas = DB::table('komoditas')->value('id');

        // Lewati kalau data master dari teman belum ada
        if (! $pengecer || ! $petani || ! $komoditas) {
            return;
        }

        DB::table('pesanan')->insert([
            'kode' => 'PSN-0001', 'pengecer_id' => $pengecer, 'petani_id' => $petani,
            'komoditas_id' => $komoditas, 'jumlah_pesan' => 100, 'tanggal_pesan' => now()->toDateString(),
            'status' => 'baru', 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
