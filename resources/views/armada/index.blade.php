@extends('layouts.app')

@section('judul', 'Armada Pengiriman')

@section('isi')
    <div class="page-frame">
        <header class="page-heading">
            <h1>Armada Pengiriman</h1>
            <p>Kelola kendaraan, kurir, dan jadwal pengiriman hasil panen.</p>
        </header>

        <nav class="tabs">
            <a class="tab" href="{{ route('kendaraan.index') }}">Daftar Kendaraan</a>
            <a class="tab" href="{{ route('kendaraan.tambah') }}">Tambah Kendaraan</a>
            <a class="tab" href="{{ route('kurir.index') }}">Data Kurir</a>
            <a class="tab" href="{{ route('jadwal.index') }}">Jadwal Pengiriman</a>
            <a class="tab" href="{{ route('kendaraan.tersedia') }}">Ketersediaan Armada</a>
            <a class="tab" href="{{ route('riwayat.index') }}">Riwayat Pemakaian</a>
        </nav>

        <div class="stats">
            <div class="stat"><span>Total Kendaraan</span><strong id="stat-kendaraan">-</strong></div>
            <div class="stat"><span>Armada Tersedia</span><strong id="stat-tersedia">-</strong></div>
            <div class="stat"><span>Total Kurir</span><strong id="stat-kurir">-</strong></div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.page-frame{width:100%;text-align:left}
.page-heading{margin-bottom:20px}
.page-heading h1{font-size:clamp(30px,4vw,44px);margin:0 0 5px;color:#354024}
.page-heading p{color:#4C3D19;margin:0}
.tabs{display:flex!important;flex-direction:row!important;gap:8px;flex-wrap:wrap;margin-bottom:22px}
.tabs .tab{display:inline-flex!important;width:auto!important;flex:0 0 auto!important;padding:10px 20px;border-radius:10px;border:1px solid #35402440;background:#FFF9ED;color:#354024;text-decoration:none;font-size:14px;font-weight:600}
.tabs .tab:hover{background:#A34E14;color:#FFF9ED;border-color:#A34E14}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
.stat{border:1px solid #35402426;border-radius:14px;background:#F6EFE2;padding:18px}
.stat span{display:block;font-size:13px;color:#4C3D19;margin-bottom:6px}
.stat strong{font-size:32px;color:#354024}
</style>
@endpush

@push('scripts')
<script>
(() => {
    const isi = (id, url) => axios.get(url)
        .then(({ data }) => document.getElementById(id).textContent = (data.data || []).length)
        .catch(() => document.getElementById(id).textContent = '0');
    isi('stat-kendaraan', '/api/kendaraan');
    isi('stat-tersedia', '/api/kendaraan/tersedia');
    isi('stat-kurir', '/api/kurir');
})();
</script>
@endpush
