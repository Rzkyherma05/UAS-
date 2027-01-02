@extends('layouts.app')

@section('judul', 'Data Kurir')

@section('isi')
    <div class="page-frame">
        <nav class="tabs">
            <a class="tab" href="{{ route('kendaraan.index') }}">Daftar Kendaraan</a>
            <a class="tab" href="{{ route('kendaraan.tambah') }}">Tambah Kendaraan</a>
            <a class="tab active" href="{{ route('kurir.index') }}">Data Kurir</a>
            <a class="tab" href="{{ route('jadwal.index') }}">Jadwal Pengiriman</a>
            <a class="tab" href="{{ route('kendaraan.tersedia') }}">Ketersediaan Armada</a>
            <a class="tab" href="{{ route('riwayat.index') }}">Riwayat Pemakaian</a>
        </nav>

        <span class="label">&#9679; ARMADA &amp; LOGISTIK</span>
        <header class="page-heading">
            <div>
                <h1>Data Kurir</h1>
                <p>Data kurir dan kendaraan yang ditugaskan.</p>
            </div>
            <a class="page-button" href="{{ route('kurir.tambah') }}">+ Tambah kurir</a>
        </header>

        <div id="kurir-list">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th>Kendaraan</th>
                        </tr>
                    </thead>
                    <tbody><tr><td colspan="3" class="table-message">Memuat data...</td></tr></tbody>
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
.page-button{display:inline-block;width:auto;padding:11px 18px;border:1px solid #354024;border-radius:9px;background:#354024;color:#FFF9ED;text-decoration:none;font-size:14px}
.page-button:hover{background:#465530}
.table-wrap{overflow:auto;border:1px solid #35402426;border-radius:14px;background:rgba(246,239,226,.96)}
table{width:100%;border-collapse:collapse;text-align:left}
th,td{padding:13px 16px;border-bottom:1px solid #3540241c}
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
    const tbody = document.querySelector('#kurir-list tbody');

    axios.get('/api/kurir')
        .then(({ data }) => {
            const rows = data.data || [];
            tbody.innerHTML = rows.length
                ? rows.map((row) => `<tr>
                    <td>${SiPanen.esc(row.nama)}</td>
                    <td>${SiPanen.esc(row.no_hp)}</td>
                    <td>${SiPanen.esc(row.kendaraan?.plat_nomor || '-')} ${row.kendaraan ? '- ' + SiPanen.esc(row.kendaraan.jenis) : ''}</td>
                </tr>`).join('')
                : '<tr><td colspan="3" class="table-message">Belum ada data kurir.</td></tr>';
        })
        .catch((error) => {
            tbody.innerHTML = '<tr><td colspan="3" class="table-message">Data kurir gagal dimuat.</td></tr>';
            SiPanen.notif(SiPanen.galat(error), 'danger');
        });
})();
</script>
@endpush
