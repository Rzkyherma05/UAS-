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
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($halaman === 'petani')
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
                    <form method="GET" action="{{ route('petani.index') }}" class="d-flex gap-2" role="search">
                        <label class="visually-hidden" for="cari">Cari nama, desa, atau nomor HP</label>
                        <input id="cari" name="cari" type="search" class="form-control"
                               placeholder="Cari nama, desa, atau nomor HP" value="{{ $cari }}">
                        <button class="btn btn-outline-success" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
                    </form>
                    <a class="btn btn-success" href="{{ route('petani.create') }}">
                        <i class="bi bi-plus-lg me-1"></i>Tambah petani
                    </a>
                </div>
                
