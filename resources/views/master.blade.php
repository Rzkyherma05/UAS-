@extends('layouts.app')
@php
    $judulHalaman = match ($halaman) {
        'petani' => 'Daftar Petani',
        'petani-form' => $petani->exists ? 'Ubah Petani' : 'Tambah Petani',
        'komoditas' => 'Data Komoditas',
        'komoditas-form' => $komoditas->exists ? 'Ubah Komoditas' : 'Tambah Komoditas',
        'lahan' => 'Data Lahan',
        'lahan-form' => $lahan->exists ? 'Ubah Data Lahan' : 'Tambah Data Lahan',
        'stok-panen' => 'Stok Hasil Panen',
        'stok-panen-form' => $stokPanen->exists ? 'Ubah Stok Panen' : 'Tambah Stok Panen',
    };
    