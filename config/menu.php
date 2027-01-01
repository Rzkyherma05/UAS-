<?php

// Daftar menu sidebar. Masih kosong; tiap anggota menambahkan menunya di dalam return [ ... ].
// Contoh:
// [
//     'judul' => 'Master Petani', 'ikon' => 'bi-flower1', 'anggota' => 2,
//     'peran' => ['petugas'],
//     'pola'  => ['petani', 'petani/*'],
//     'sub'   => [
//         ['nama' => 'Daftar petani', 'url' => '/petani'],
//     ],
// ],
return [
     [
        'judul' => 'Pesanan', 'ikon' => 'bi-cart3', 'anggota' => 4,
        'peran' => ['petugas'],
        'pola'  => ['pesanan', 'pesanan/*'],
        'sub'   => [
            ['nama' => 'Buat pesanan', 'url' => '/pesanan/tambah'],
        
        'judul' => 'Distribusi', 'ikon' => 'bi-truck', 'anggota' => 5,
        'peran' => ['petugas'],
        'pola'  => ['armada', 'armada/*'],
        'sub'   => [['nama' => 'Data armada', 'url' => '/armada']],
        ],
    ],
];
