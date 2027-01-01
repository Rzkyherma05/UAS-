@extends('layouts.app')

@section('judul', 'Riwayat Pemakaian')

@section('isi')
    <div class="page-frame">
        <header class="page-heading">
            <div>
                <h1>Riwayat Pemakaian</h1>
                <p>Catatan pemakaian kendaraan untuk pengiriman hasil panen.</p>
            </div>
            <a class="btn-kembali" href="{{ route('armada.index') }}">Kembali</a>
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
.page-frame{width:min(100%,980px);text-align:left}
.page-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:22px}
.page-heading h1{font-size:clamp(28px,4vw,40px);margin:0 0 5px}
.page-heading p{color:#4C3D19;margin:0}
.btn-kembali{border:1px solid #354024;border-radius:10px;padding:9px 16px;color:#354024;text-decoration:none;font-size:14px;background:#FFF9ED;white-space:nowrap}
.btn-kembali:hover{background:#F6EFE2}
.tabel-wrap{border:1px solid #35402426;border-radius:14px;background:#FFF9ED;overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:14px}
th{text-align:left;padding:13px 16px;background:#F6EFE2;color:#354024;border-bottom:1px solid #35402426}
td{padding:13px 16px;color:#4C3D19;border-bottom:1px solid #35402414}
tbody tr:last-child td{border-bottom:none}
.kosong{text-align:center;padding:28px 16px}
</style>
@endpush
