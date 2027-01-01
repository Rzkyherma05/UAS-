@extends('layouts.app')

@section('judul', 'Riwayat Pemakaian')

@section('isi')
    <div class="page-frame">
        <nav class="tabs">
            <a class="tab" href="{{ route('kendaraan.index') }}">Daftar Kendaraan</a>
            <a class="tab" href="{{ route('kendaraan.tambah') }}">Tambah Kendaraan</a>
            <a class="tab" href="{{ route('kurir.index') }}">Data Kurir</a>
            <a class="tab" href="{{ route('jadwal.index') }}">Jadwal Pengiriman</a>
            <a class="tab" href="{{ route('kendaraan.tersedia') }}">Ketersediaan Armada</a>
            <a class="tab active" href="{{ route('riwayat.index') }}">Riwayat Pemakaian</a>
        </nav>

        <span class="label">&#9679; ARMADA &amp; LOGISTIK</span>
        <header class="page-heading">
            <h1>Riwayat Pemakaian</h1>
            <p>Catatan pemakaian kendaraan untuk pengiriman hasil panen.</p>
        </header>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pesanan</th>
                        <th>Kendaraan</th>
                        <th>Plat Nomor</th>
                        <th>Kurir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $r)
                        <tr>
                            <td>{{ $r->tanggal }}</td>
                            <td>#{{ $r->pesanan_id }}</td>
                            <td>{{ $r->jenis }}</td>
                            <td>{{ $r->plat_nomor }}</td>
                            <td>{{ $r->nama_kurir }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="kosong">Belum ada riwayat pemakaian kendaraan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
<style>
.page-frame{width:100%;text-align:left}
.tabs{display:flex!important;flex-direction:row!important;gap:8px;flex-wrap:wrap;margin-bottom:26px}
.tabs .tab{display:inline-flex!important;width:auto!important;flex:0 0 auto!important;padding:10px 20px;border-radius:10px;border:1px solid #35402440;background:#FFF9ED;color:#354024;text-decoration:none;font-size:14px;font-weight:600}
.tabs .tab.active{background:#A34E14;color:#FFF9ED;border-color:#A34E14}
.label{display:inline-block;background:#354024;color:#FFF9ED;padding:6px 14px;border-radius:999px;font-size:11px;letter-spacing:1px;font-weight:600;margin-bottom:14px}
.page-heading{margin-bottom:18px}
.page-heading h1{font-size:clamp(30px,4vw,44px);margin:0 0 5px;color:#354024}
.page-heading p{color:#4C3D19;margin:0}
.tabel-wrap{border:1px solid #35402426;border-radius:14px;background:rgba(246,239,226,.96);overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:14px}
th{text-align:left;padding:13px 16px;color:#4C3D19;border-bottom:1px solid #3540241c}
td{padding:13px 16px;color:#354024;border-bottom:1px solid #35402414}
tbody tr:last-child td{border-bottom:none}
.kosong{text-align:center;padding:28px 16px}
</style>
@endpush
