@extends('layouts.app')

@section('judul', $tersedia ? 'Ketersediaan Armada' : 'Daftar Kendaraan')

@section('isi')
    <div class="page-frame">
        <header class="page-heading">
            <div>
                <h1>{{ $tersedia ? 'Ketersediaan Armada' : 'Daftar Kendaraan' }}</h1>
                <p>{{ $tersedia ? 'Kendaraan dengan status tersedia.' : 'Data kendaraan armada pengiriman.' }}</p>
            </div>
            <div class="page-actions">
                <a class="page-button page-button-secondary" href="{{ route('kendaraan.tersedia') }}">Lihat yang tersedia</a>
                <a class="page-button" href="{{ route('kendaraan.tambah') }}">Tambah kendaraan</a>
            </div>
        </header>

                <div id="kendaraan-list" data-endpoint="{{ $tersedia ? 'kendaraan/tersedia' : 'kendaraan' }}" data-aksi="{{ $tersedia ? '0' : '1' }}">
            @if (!$tersedia)
                <input id="cari-kendaraan" type="search" placeholder="Cari plat nomor atau jenis..." style="width:100%;padding:11px 14px;margin-bottom:14px;border:1px solid #35402440;border-radius:9px;background:#FFF9ED;font-size:14px">
            @endif
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Plat nomor</th>
                            <th>Jenis</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            @if (!$tersedia)<th>Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody><tr><td colspan="5" class="table-message">Memuat data...</td></tr></tbody>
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
.page-actions{display:flex;gap:8px;flex-wrap:wrap}
.page-button{display:inline-block;padding:10px 14px;border:1px solid #354024;border-radius:9px;background:#354024;color:#FFF9ED;text-decoration:none;font-size:14px}
.page-button:hover{background:#465530}
.page-button-secondary{background:#F6EFE2;color:#354024}
.table-wrap{overflow:auto;border:1px solid #35402426;border-radius:14px;background:#F6EFE2}
table{width:100%;border-collapse:collapse;text-align:left}
th,td{padding:12px 15px;border-bottom:1px solid #3540241c}
th{font-size:13px;color:#4C3D19}
td{font-size:14px}
tbody tr:last-child td{border-bottom:0}
.table-message{text-align:center;color:#4C3D19;padding:24px}
.status-badge{display:inline-block;padding:4px 9px;border-radius:999px;background:#e4edd8;color:#283d19;text-transform:capitalize}
@media(max-width:600px){th,td{padding:10px;font-size:13px}.page-button{font-size:13px}}
</style>
@endpush

@push('scripts')
<script>
(() => {
    const root = document.getElementById('kendaraan-list');
    const tbody = root.querySelector('tbody');
    const cari = document.getElementById('cari-kendaraan');
    const esc = SiPanen.esc;
    const kolom = cari ? 5 : 4;
    let semua = [];

    function render() {
        const kata = (cari?.value || '').toLowerCase();
        const rows = semua.filter((r) =>
            r.plat_nomor.toLowerCase().includes(kata) || r.jenis.toLowerCase().includes(kata));
        tbody.innerHTML = rows.length
            ? rows.map((row) => `<tr>
                <td>${esc(row.plat_nomor)}</td>
                <td>${esc(row.jenis)}</td>
                <td>${esc(row.kapasitas_kg)} kg</td>
                <td><span class="status-badge">${esc(row.status)}</span></td>
                ${cari ? `<td>
                    <button data-ubah="${row.id}" style="padding:6px 10px;border:1px solid #354024;border-radius:7px;background:#F6EFE2;cursor:pointer">Ubah</button>
                    <button data-hapus="${row.id}" style="padding:6px 10px;border:1px solid #8a3324;border-radius:7px;background:#f7e3de;color:#8a3324;cursor:pointer">Hapus</button>
                </td>` : ''}
            </tr>`).join('')
            : `<tr><td colspan="${kolom}" class="table-message">Tidak ada kendaraan yang cocok.</td></tr>`;
    }

    function muat() {
        axios.get('/api/' + root.dataset.endpoint)
            .then(({ data }) => { semua = data.data || []; render(); })
            .catch((error) => {
                tbody.innerHTML = `<tr><td colspan="${kolom}" class="table-message">Data kendaraan gagal dimuat.</td></tr>`;
                SiPanen.notif(SiPanen.galat(error), 'danger');
            });
    }

    cari?.addEventListener('input', render);

    tbody.addEventListener('click', async (e) => {
        const ubah = e.target.closest('[data-ubah]');
        const hapus = e.target.closest('[data-hapus]');

        if (hapus) {
            const row = semua.find((r) => r.id == hapus.dataset.hapus);
            if (!confirm(`Hapus kendaraan ${row.plat_nomor}?`)) return;
            try {
                const { data } = await axios.delete('/api/kendaraan/' + row.id);
                SiPanen.notif(data.message);
                muat();
            } catch (error) { SiPanen.notif(SiPanen.galat(error), 'danger'); }
        }

        if (ubah) {
            const row = semua.find((r) => r.id == ubah.dataset.ubah);
            const plat_nomor = prompt('Plat nomor:', row.plat_nomor);
            if (plat_nomor === null) return;
            const jenis = prompt('Jenis kendaraan:', row.jenis);
            if (jenis === null) return;
            const kapasitas_kg = prompt('Kapasitas (kg):', row.kapasitas_kg);
            if (kapasitas_kg === null) return;
            const status = prompt('Status (tersedia/dipakai/perawatan):', row.status);
            if (status === null) return;
            try {
                const { data } = await axios.put('/api/kendaraan/' + row.id,
                    { plat_nomor, jenis, kapasitas_kg, status });
                SiPanen.notif(data.message);
                muat();
            } catch (error) { SiPanen.notif(SiPanen.galat(error), 'danger'); }
        }
    });

    muat();
})();
</script>
@endpush
