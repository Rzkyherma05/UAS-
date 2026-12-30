<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Petani;
use App\Models\Komoditas;
use App\Models\Lahan;
use App\Models\StokPanen;

class MasterPetaniSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh Petani
        $p1 = Petani::create([
            'nama' => 'Budi Santoso',
            'desa' => 'Sukamaju',
            'no_hp' => '081234567890',
        ]);
        $p2 = Petani::create([
            'nama' => 'Siti Aminah',
            'desa' => 'Ciburuy',
            'no_hp' => '081298765432',
        ]);

        // Data contoh Komoditas
        $k1 = Komoditas::create(['nama' => 'Padi']);
        $k2 = Komoditas::create(['nama' => 'Jagung']);
        $k3 = Komoditas::create(['nama' => 'Cabai']);

        // Data contoh Lahan
        Lahan::create([
            'petani_id' => $p1->id,
            'komoditas_id' => $k1->id,
            'luas' => 2.5,
        ]);
        Lahan::create([
            'petani_id' => $p2->id,
            'komoditas_id' => $k2->id,
            'luas' => 1.8,
        ]);

        // Data contoh Stok Panen
        StokPanen::create([
            'petani_id' => $p1->id,
            'komoditas_id' => $k1->id,
            'jumlah' => 500,
            'tanggal_panen' => '2026-12-20',
        ]);
        StokPanen::create([
            'petani_id' => $p2->id,
            'komoditas_id' => $k2->id,
            'jumlah' => 300,
            'tanggal_panen' => '2026-12-25',
        ]);
    }
}