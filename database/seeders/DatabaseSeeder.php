<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('users')->insert([
            ['name' => 'Petugas Gudang', 'email' => 'petugas@sipanen.test',  'password' => Hash::make('password'), 'role' => 'petugas',  'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pimpinan Dinas', 'email' => 'pimpinan@sipanen.test', 'password' => Hash::make('password'), 'role' => 'pimpinan', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->call([
            MasterPetaniSeeder::class,
        ]);
    }
}
