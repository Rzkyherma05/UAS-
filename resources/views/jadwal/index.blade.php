@extends('layouts.app')

@section('judul', 'Jadwal Pengiriman')

@section('isi')
    <div class="page-frame">
        <header class="page-heading">
            <div>
                <h1>Jadwal Pengiriman</h1>
                <p>Jadwal kendaraan dan kurir untuk setiap pesanan.</p>
            </div>
            <a href="{{ route('jadwal.tambah') }}" style="border:0;border-radius:10px;padding:11px 18px;background:#354024;color:#FFF9ED;text-decoration:none;font-size:14px">+ Tambah Jadwal</a>
        </header>

        <div id="jadwal-list">
            <input id="cari-jadwal" type="search" placeholder="Cari plat nomor atau nama kurir..." style="width:100%;padding:11px 14px;margin-bottom:14px;border:1px solid #35402440;border-radius:9px;background:#FFF9ED;font-size:14px">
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
.page-frame{width:min(100%,980px);text-align:left}
.page-heading{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:22px}
.page-heading h1{font-size:clamp(28px,4vw,40px);margin:0 0 5px}
.page-heading p{color:#4C3D19}
.table-wrap{overflow:auto;border:1px solid #35402426;border-radius:14px;background:#F6EFE2}
table{width:100%;border-collapse:collapse;text-align:left}
th,td{padding:12px 15px;border-bottom:1px solid #3540241c}
th{font-size:13px;color:#4C3D19}
td{font-size:14px}
tbody tr:last-child td{border-bottom:0}
.table-message{text-align:center;color:#4C3D19;padding:24px}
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
                <td>${row.status === 'selesai' ? '<span class="badge bg-success">Selesai</span>' : '<span class="badge bg-warning text-dark">Belum</span> <button class="btn btn-sm btn-success" onclick="tandaiSelesai(' + row.id + ')">Selesai</button>'}</td>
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
