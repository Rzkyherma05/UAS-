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
@endphp

@section('judul', $judulHalaman)

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $judulHalaman }}</h1>
            <p class="text-secondary mb-0">Kelola data petani, komoditas, lahan, dan hasil panen.</p>
        </div>
    </div>
    <nav class="nav nav-pills flex-wrap gap-2 mb-4" aria-label="Navigasi Master Petani">
        <a class="nav-link {{ str_starts_with($halaman, 'petani') ? 'active' : '' }}" href="{{ route('petani.index') }}">Petani</a>
        <a class="nav-link {{ str_starts_with($halaman, 'komoditas') ? 'active' : '' }}" href="{{ route('komoditas.index') }}">Komoditas</a>
        <a class="nav-link {{ str_starts_with($halaman, 'lahan') ? 'active' : '' }}" href="{{ route('lahan.index') }}">Lahan</a>
        <a class="nav-link {{ str_starts_with($halaman, 'stok-panen') ? 'active' : '' }}" href="{{ route('stok-panen.index') }}">Stok hasil panen</a>
    </nav>