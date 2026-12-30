@extends('layouts.app')

@section('judul', 'Daftar Kurir')

@section('isi')
    <div class="page-frame">
        <header class="page-heading">
            <div>
                <h1>Daftar Kurir</h1>
                <p>Data kurir dan kendaraan yang ditugaskan.</p>
            </div>
            <a class="page-button" href="{{ route('kurir.tambah') }}">Tambah kurir</a>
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
.page-frame{width:min(100%,980px);text-align:left}
.page-heading{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:22px}
.page-heading h1{font-size:clamp(28px,4vw,40px);margin:0 0 5px}
.page-heading p{color:#4C3D19}
.page-button{display:inline-block;padding:10px 14px;border:1px solid #354024;border-radius:9px;background:#354024;color:#FFF9ED;text-decoration:none;font-size:14px}
.page-button:hover{background:#465530}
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
