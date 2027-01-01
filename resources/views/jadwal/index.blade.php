@extends('layouts.app')

@section('judul', 'Jadwal Pengiriman')

@section('isi')
    <div class="page-frame">
        <nav class="tabs">
            <a class="tab" href="{{ route('kendaraan.index') }}">Daftar Kendaraan</a>
            <a class="tab" href="{{ route('kendaraan.tambah') }}">Tambah Kendaraan</a>
            <a class="tab" href="{{ route('kurir.index') }}">Data Kurir</a>
            <a class="tab active" href="{{ route('jadwal.index') }}">Jadwal Pengiriman</a>
            <a class="tab" href="{{ route('kendaraan.tersedia') }}">Ketersediaan Armada</a>
            <a class="tab" href="{{ route('riwayat.index') }}">Riwayat Pemakaian</a>
        </nav>

        <span class="label">&#9679; ARMADA &amp; LOGISTIK</span>

        <div id="jadwal-list">
            <header class="page-heading">
                <div>
                    <h1>Jadwal Pengiriman</h1>
                    <p>Jadwal kendaraan dan kurir untuk setiap pesanan.</p>
                </div>
                <div class="page-actions">
                    <input id="cari-jadwal" type="search" placeholder="Cari plat nomor atau nama kurir...">
                    <a class="page-button" href="{{ route('jadwal.tambah') }}">+ Tambah Jadwal</a>
                </div>
            </header>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Pesanan</th>
                            <th>Plat nomor</th>
                            <th>Jenis</th>
                            <th>Kurir</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody><tr><td colspan="6" class="table-message">Memuat data...</td></tr></tbody>
                </table>
            </div>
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
.page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:18px}
.page-heading h1{font-size:clamp(30px,4vw,44px);margin:0 0 5px;color:#354024}
.page-heading p{color:#4C3D19;margin:0}
.page-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
#cari-jadwal{width:min(100%,300px);padding:11px 14px;border:1px solid #35402440;border-radius:9px;background:#FFF9ED;font-size:14px}
.page-button{display:inline-block;width:auto;padding:11px 18px;border:1px solid #354024;border-radius:9px;background:#354024;color:#FFF9ED;text-decoration:none;font-size:14px}
.table-wrap{overflow:auto;border:1px solid #35402426;border-radius:14px;background:rgba(246,239,226,.96)}
table{width:100%;border-collapse:collapse;text-align:left}
th,td{padding:13px 16px;border-bottom:1px solid #3540241c}
th{font-size:13px;color:#4C3D19}
td{font-size:14px}
tbody tr:last-child td{border-bottom:0}
.table-message{text-align:center;color:#4C3D19;padding:24px}
.badge-selesai{background:#354024;color:#FFF9ED;padding:3px 12px;border-radius:999px;font-size:12px;font-weight:600}
.badge-belum{background:#F3E2A7;color:#7A5B00;padding:3px 12px;border-radius:999px;font-size:12px;font-weight:600}
.btn-selesai{background:#889063;color:#fff;border:none;padding:5px 14px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;margin-left:6px}
.btn-selesai:hover{background:#354024}
@media(max-width:600px){th,td{padding:10px;font-size:13px}}
</style>
@endpush

@push('scripts')
<script>
(() => {
    const root = document.getElementById('jadwal-list');
    const tbody = root.querySelector('tbody');
    const cari = document.getElementById('cari-jadwal');
    const esc = SiPanen.esc;
    let semua = [];

    function render() {
        const kata = cari.value.toLowerCase();
        const rows = semua.filter((r) =>
            r.plat_nomor.toLowerCase().includes(kata) || r.nama_kurir.toLowerCase().includes(kata));
        tbody.innerHTML = rows.length
            ? rows.map((row) => `<tr>
                <td>${esc(row.tanggal)}</td>
                <td>#${esc(row.pesanan_id)}</td>
                <td>${esc(row.plat_nomor)}</td>
                <td>${esc(row.jenis)}</td>
                <td>${esc(row.nama_kurir)}</td>
                <td>${row.status === 'selesai' ? '<span class="badge-selesai">Selesai</span>' : '<span class="badge-belum">Belum</span> <button class="btn-selesai" onclick="tandaiSelesai(' + row.id + ')">Selesai</button>'}</td>
            </tr>`).join('')
            : `<tr><td colspan="6" class="table-message">Belum ada jadwal pengiriman.</td></tr>`;
    }
    window.tandaiSelesai = (id) => {
    axios.post('/jadwal-pengiriman/' + id + '/selesai')
        .then(() => location.reload())
        .catch((error) => SiPanen.notif(SiPanen.galat(error), 'danger'));
};

    cari.addEventListener('input', render);

    axios.get('/api/jadwal-pengiriman')
        .then(({ data }) => { semua = data.data || []; render(); })
        .catch((error) => {
            tbody.innerHTML = `<tr><td colspan="6" class="table-message">Data jadwal gagal dimuat.</td></tr>`;
            SiPanen.notif(SiPanen.galat(error), 'danger');
        });
})();
</script>
@endpush
