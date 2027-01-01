@extends('layouts.app')

@section('judul', 'Armada Pengiriman')

@section('isi')
    <div class="page-frame">
        <header class="page-heading">
            <div>
                <h1>Armada Pengiriman</h1>
                <p>Kelola kendaraan, kurir, dan jadwal pengiriman hasil panen.</p>
            </div>
        </header>

        <div class="stats">
            <div class="stat"><span>Total Kendaraan</span><strong id="stat-kendaraan">-</strong></div>
            <div class="stat"><span>Armada Tersedia</span><strong id="stat-tersedia">-</strong></div>
            <div class="stat"><span>Total Kurir</span><strong id="stat-kurir">-</strong></div>
        </div>

        <div class="cards">
            <a class="card" href="{{ route('kendaraan.index') }}">
                <span class="num">1</span><h2>Daftar Kendaraan</h2>
                <p>Lihat, cari, ubah, dan hapus data kendaraan armada.</p>
            </a>
            <a class="card" href="{{ route('kendaraan.tambah') }}">
                <span class="num">2</span><h2>Tambah Kendaraan</h2>
                <p>Daftarkan kendaraan baru ke armada pengiriman.</p>
            </a>
            <a class="card" href="{{ route('kurir.index') }}">
                <span class="num">3</span><h2>Data Kurir</h2>
                <p>Kelola data kurir yang bertugas mengantar panen.</p>
            </a>
            <a class="card" href="{{ route('jadwal.index') }}">
                <span class="num">4</span><h2>Jadwal Pengiriman</h2>
                <p>Atur jadwal dan penugasan pengiriman ke kurir.</p>
            </a>
            <a class="card" href="{{ route('kendaraan.tersedia') }}">
                <span class="num">5</span><h2>Ketersediaan Armada</h2>
                <p>Kendaraan yang tersedia dan siap dipakai.</p>
            </a>
            <a class="card" href="{{ route('riwayat.index') }}">
                <span class="num">6</span><h2>Riwayat Pemakaian</h2>
                <p>Catatan pemakaian kendaraan untuk pengiriman.</p>
            </a>
        </div>
    </div>
@endsection

@push('styles')
<style>
.page-frame{width:min(100%,980px);text-align:left}
.page-heading{margin-bottom:22px}
.page-heading h1{font-size:clamp(28px,4vw,40px);margin:0 0 5px}
.page-heading p{color:#4C3D19}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:22px}
.stat{border:1px solid #35402426;border-radius:14px;background:#F6EFE2;padding:16px}
.stat span{display:block;font-size:13px;color:#4C3D19;margin-bottom:6px}
.stat strong{font-size:30px;color:#354024}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px}
.card{display:block;border:1px solid #35402426;border-radius:14px;background:#FFF9ED;padding:18px;text-decoration:none;color:inherit}
.card:hover{border-color:#354024;background:#F6EFE2}
.card .num{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:999px;background:#354024;color:#FFF9ED;font-size:14px;margin-bottom:10px}
.card h2{font-size:18px;margin:0 0 6px;color:#354024}
.card p{font-size:14px;color:#4C3D19;margin:0}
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
