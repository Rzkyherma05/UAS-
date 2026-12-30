@extends('layouts.app')

@section('title', $judul)

@push('styles')
<style>
.pesanan-list{width:min(1100px,100%);margin:0 auto;text-align:left}
.pesanan-list-head{display:flex;justify-content:space-between;align-items:end;gap:16px;flex-wrap:wrap;margin-bottom:20px}
.pesanan-list-head h1{font-size:clamp(28px,4vw,40px);color:#354024}
.pesanan-table-card{background:#F6EFE2;border:1px solid #35402420;border-radius:16px;padding:20px;overflow:hidden}
.pesanan-search{width:min(340px,100%);padding:10px 12px;border:1px solid #C6B799;border-radius:9px;background:#FFFDF8;color:#354024}
.pesanan-table-wrap{overflow-x:auto}
.pesanan-table{width:100%;border-collapse:collapse;min-width:760px;font-size:13px}
.pesanan-table th,.pesanan-table td{padding:12px 10px;border-bottom:1px solid #35402420;text-align:left;white-space:nowrap}
.pesanan-table th{color:#354024;background:#E9DFC9}
.pesanan-status{display:inline-block;padding:4px 9px;border-radius:20px;background:#e7dfcf;color:#4C3D19;text-transform:capitalize}
.pesanan-status.sebagian{background:#f4e5b9}.pesanan-status.selesai{background:#dce9cf}.pesanan-status.batal{background:#f3d8d2}
.pesanan-empty{padding:25px;text-align:center;color:#6b624d}
.pesanan-note{font-size:12px;color:#6b624d;margin-top:12px}
</style>
@endpush

@section('content')
<div class="pesanan-list">
    <div class="pesanan-list-head">
        <div>
            <span class="role-badge">Manajemen Pesanan</span>
            <h1>{{ $judul }}</h1>
            <p>{{ $deskripsi }}</p>
        </div>
        @if($halaman === 'daftar' || $halaman === 'cari')
            <input id="cari-pesanan" class="pesanan-search" type="search" placeholder="Cari kode atau nama pengecer...">
        @endif
    </div>
    <div class="pesanan-table-card">
        <div class="pesanan-table-wrap">
            <table class="pesanan-table">
                <thead>
                    <tr>
                        <th>Kode</th><th>Pengecer</th><th>Petani</th><th>Komoditas</th>
                        <th>Jumlah (kg)</th><th>Tanggal</th><th>Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-pesanan">
                    <tr><td colspan="7" class="pesanan-empty">Memuat data pesanan...</td></tr>
                </tbody>
            </table>
        </div>
        <p id="info-pesanan" class="pesanan-note"></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const tbody = document.getElementById('tbody-pesanan');
    const info = document.getElementById('info-pesanan');
    const search = document.getElementById('cari-pesanan');
    const page = @json($halaman);
    let allRows = [];

    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[ch]));

    function render() {
        const q = (search?.value || '').trim().toLowerCase();
        let rows = allRows;
        if (page === 'berjalan') rows = rows.filter(r => ['baru','sebagian'].includes(String(r.status).toLowerCase()));
        if (page === 'selesai') rows = rows.filter(r => String(r.status).toLowerCase() === 'selesai');
        if (page === 'dibatalkan') rows = rows.filter(r => String(r.status).toLowerCase() === 'batal');
        if (q) rows = rows.filter(r => [r.kode,r.pengecer_nama,r.petani_nama,r.komoditas_nama].some(v => String(v ?? '').toLowerCase().includes(q)));

        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="pesanan-empty">Belum ada pesanan yang sesuai.</td></tr>';
            info.textContent = '0 pesanan ditemukan.';
            return;
        }

        tbody.innerHTML = rows.map(r => `
            <tr>
                <td><strong>${escapeHtml(r.kode)}</strong></td>
                <td>${escapeHtml(r.pengecer_nama)}</td>
                <td>${escapeHtml(r.petani_nama)}</td>
                <td>${escapeHtml(r.komoditas_nama)}</td>
                <td>${Number(r.jumlah_pesan || 0).toLocaleString('id-ID')} kg</td>
                <td>${escapeHtml(r.tanggal_pesan)}</td>
                <td><span class="pesanan-status ${escapeHtml(r.status)}">${escapeHtml(r.status)}</span></td>
            </tr>`).join('');
        info.textContent = `${rows.length} pesanan ditampilkan.`;
    }

    try {
        const response = await axios.get('/api/pesanan');
        allRows = response.data.data || [];
        render();
    } catch (error) {
        tbody.innerHTML = '<tr><td colspan="7" class="pesanan-empty">Data pesanan gagal dimuat. Periksa API dan database.</td></tr>';
        info.textContent = error.response?.data?.message || 'Terjadi kesalahan saat mengambil data.';
    }
    search?.addEventListener('input', render);
});
</script>
@endpush
