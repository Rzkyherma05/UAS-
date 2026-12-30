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

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Desa</th>
                        <th>No. HP</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($petaniList as $petani)
                    <tr>
                        <td>{{ $petani->nama }}</td>
                        <td>{{ $petani->desa }}</td>
                        <td>{{ $petani->no_hp }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('petani.edit', $petani) }}">Ubah</a>
                            <form class="d-inline" method="POST" action="{{ route('petani.destroy', $petani) }}"
                                onsubmit="return confirm('Hapus data petani ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">Belum ada data petani.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $petaniList->links() }}</div>
    </div>
</div>
@elseif ($halaman === 'petani-form')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $petani->exists ? route('petani.update', $petani) : route('petani.store') }}">
            @csrf
            @if ($petani->exists) @method('PUT') @endif
            <div class="mb-3">
                <label for="nama" class="form-label">Nama petani</label>
                <input id="nama" name="nama" class="form-control" maxlength="100" required
                    value="{{ old('nama', $petani->nama) }}">
            </div>
            <div class="mb-3">
                <label for="desa" class="form-label">Desa</label>
                <input id="desa" name="desa" class="form-control" maxlength="100" required
                    value="{{ old('desa', $petani->desa) }}">
            </div>
            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor HP</label>
                <input id="no_hp" name="no_hp" type="tel" class="form-control" maxlength="20" required
                    value="{{ old('no_hp', $petani->no_hp) }}">
            </div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="{{ route('petani.index') }}">Batal</a>
        </form>
    </div>
</div>
@elseif ($halaman === 'komoditas')
<div class="d-flex justify-content-end mb-3">
    <a class="btn btn-success" href="{{ route('komoditas.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah komoditas</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama komoditas</th>
                    <th>Data lahan</th>
                    <th>Data panen</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($komoditasList as $komoditas)
                <tr>
                    <td>{{ $komoditas->nama }}</td>
                    <td>{{ $komoditas->lahan_count }}</td>
                    <td>{{ $komoditas->stok_panen_count }}</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('komoditas.edit', $komoditas) }}">Ubah</a>
                        <form class="d-inline" method="POST" action="{{ route('komoditas.destroy', $komoditas) }}"
                            onsubmit="return confirm('Hapus komoditas ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-secondary py-4">Belum ada data komoditas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body">{{ $komoditasList->links() }}</div>
</div>
@elseif ($halaman === 'komoditas-form')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $komoditas->exists ? route('komoditas.update', $komoditas) : route('komoditas.store') }}">
            @csrf
            @if ($komoditas->exists) @method('PUT') @endif
            <div class="mb-3">
                <label for="nama" class="form-label">Nama komoditas</label>
                <input id="nama" name="nama" class="form-control" maxlength="100" required
                    value="{{ old('nama', $komoditas->nama) }}">
            </div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="{{ route('komoditas.index') }}">Batal</a>
        </form>
    </div>
</div>
@elseif ($halaman === 'lahan')
<div class="d-flex justify-content-end mb-3">
    <a class="btn btn-success" href="{{ route('lahan.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah data lahan</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Petani</th>
                    <th>Komoditas</th>
                    <th>Luas (ha)</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lahanList as $lahan)
                <tr>
                    <td>{{ $lahan->petani->nama }}</td>
                    <td>{{ $lahan->komoditas->nama }}</td>
                    <td>{{ $lahan->luas }}</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('lahan.edit', $lahan) }}">Ubah</a>
                        <form class="d-inline" method="POST" action="{{ route('lahan.destroy', $lahan) }}"
                            onsubmit="return confirm('Hapus data lahan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-secondary py-4">Belum ada data lahan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body">{{ $lahanList->links() }}</div>
</div>
@elseif ($halaman === 'lahan-form')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $lahan->exists ? route('lahan.update', $lahan) : route('lahan.store') }}">
            @csrf
            @if ($lahan->exists) @method('PUT') @endif
            <div class="mb-3">
                <label for="petani_id" class="form-label">Petani</label>
                <select id="petani_id" name="petani_id" class="form-select" required>
                    <option value="">Pilih petani</option>
                    @foreach ($petaniList as $petani)
                    <option value="{{ $petani->id }}" @selected(old('petani_id', $lahan->petani_id) == $petani->id)>{{ $petani->nama }} — {{ $petani->desa }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="komoditas_id" class="form-label">Komoditas</label>
                <select id="komoditas_id" name="komoditas_id" class="form-select" required>
                    <option value="">Pilih komoditas</option>
                    @foreach ($komoditasList as $komoditas)
                    <option value="{{ $komoditas->id }}" @selected(old('komoditas_id', $lahan->komoditas_id) == $komoditas->id)>{{ $komoditas->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="luas" class="form-label">Luas (ha)</label>
                <input id="luas" name="luas" type="number" step="0.01" min="0.01" class="form-control" required
                    value="{{ old('luas', $lahan->luas) }}">
            </div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="{{ route('lahan.index') }}">Batal</a>
        </form>
    </div>
</div>
@elseif ($halaman === 'stok-panen')
<div class="d-flex justify-content-end mb-3">
    <a class="btn btn-success" href="{{ route('stok-panen.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah stok panen</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal panen</th>
                    <th>Petani</th>
                    <th>Komoditas</th>
                    <th>Jumlah (kg)</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stokPanenList as $stokPanen)
                <tr>
                    <td>{{ $stokPanen->tanggal_panen->format('d/m/Y') }}</td>
                    <td>{{ $stokPanen->petani->nama }}</td>
                    <td>{{ $stokPanen->komoditas->nama }}</td>
                    <td>{{ $stokPanen->jumlah }}</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('stok-panen.edit', $stokPanen) }}">Ubah</a>
                        <form class="d-inline" method="POST" action="{{ route('stok-panen.destroy', $stokPanen) }}"
                            onsubmit="return confirm('Hapus data stok panen ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-secondary py-4">Belum ada data stok panen.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body">{{ $stokPanenList->links() }}</div>
</div>
@else
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $stokPanen->exists ? route('stok-panen.update', $stokPanen) : route('stok-panen.store') }}">
            @csrf
            @if ($stokPanen->exists) @method('PUT') @endif
            <div class="mb-3">
                <label for="petani_id" class="form-label">Petani</label>
                <select id="petani_id" name="petani_id" class="form-select" required>
                    <option value="">Pilih petani</option>
                    @foreach ($petaniList as $petani)
                    <option value="{{ $petani->id }}" @selected(old('petani_id', $stokPanen->petani_id) == $petani->id)>{{ $petani->nama }} — {{ $petani->desa }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="komoditas_id" class="form-label">Komoditas</label>
                <select id="komoditas_id" name="komoditas_id" class="form-select" required>
                    <option value="">Pilih komoditas</option>
                    @foreach ($komoditasList as $komoditas)
                    <option value="{{ $komoditas->id }}" @selected(old('komoditas_id', $stokPanen->komoditas_id) == $komoditas->id)>{{ $komoditas->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah (kg)</label>
                <input id="jumlah" name="jumlah" type="number" step="0.01" min="0.01" class="form-control" required
                    value="{{ old('jumlah', $stokPanen->jumlah) }}">
            </div>
            <div class="mb-3">
                <label for="tanggal_panen" class="form-label">Tanggal panen</label>
                <input id="tanggal_panen" name="tanggal_panen" type="date" class="form-control" required
                    value="{{ old('tanggal_panen', $stokPanen->tanggal_panen?->format('Y-m-d')) }}">
            </div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="{{ route('stok-panen.index') }}">Batal</a>
        </form>
    </div>
</div>
@endif
@endsection