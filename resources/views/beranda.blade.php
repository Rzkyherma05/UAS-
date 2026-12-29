@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
.hero-wrap{max-width:680px;margin:0 auto 12px}
.stats-grid{
  width:min(860px,100%);
  display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;
  margin-top:8px;
}
@media(max-width:640px){.stats-grid{grid-template-columns:1fr}}
.stat-card{
  background:#F6EFE2;border:1.5px solid #35402422;border-radius:16px;
  padding:18px 16px;text-align:left;box-shadow:0 10px 28px #35402414;
}
.stat-label{font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:#4C3D19;margin-bottom:6px}
.stat-val{font-family:Georgia,serif;font-size:30px;color:#354024;line-height:1.1}
.panel-card{
  width:min(860px,100%);background:#F6EFE2;border:1.5px solid #35402422;
  border-radius:18px;padding:22px 20px;box-shadow:0 14px 36px #35402416;
  text-align:left;margin-top:8px;
}
.panel-head{
  display:flex;align-items:center;justify-content:space-between;gap:12px;
  flex-wrap:wrap;margin-bottom:14px;
}
.panel-head h2{
  font-family:Georgia,serif;font-weight:normal;font-size:22px;margin:0;color:#354024;
}
.head-actions{display:flex;gap:8px;flex-wrap:wrap}
.btn-sm{
  padding:7px 12px;border-radius:9px;border:1px solid #C6B799;
  background:#FFFDF8;color:#354024;font:600 13px system-ui;
  cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;
}
.btn-sm:hover{background:#E5D7C4}
.btn-sm.primary{background:#354024;border-color:#354024;color:#FFF9ED}
.btn-sm.primary:hover{background:#465530}
.btn-del{
  padding:5px 10px;border-radius:8px;border:1px solid #d79c92;
  background:#f8dfd9;color:#8c2414;font:600 12px system-ui;cursor:pointer;
}
.btn-del:hover:not(:disabled){background:#f1cbc2}
.btn-del:disabled{opacity:.6;cursor:not-allowed}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:14px;min-width:640px}
th,td{padding:10px 10px;border-bottom:1px solid #3540241c;text-align:left;vertical-align:top}
th{font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:#4C3D19;background:#E5D7C455}
tbody tr:last-child td{border-bottom:0}
.status-pill{
  display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600;
  text-transform:uppercase;letter-spacing:.04em;background:#E5D7C4;color:#354024;
}
.status-pill.selesai{background:#dce8ca;color:#283d19}
.status-pill.batal{background:#f8dfd9;color:#8c2414}
.muted-note{font-size:13px;color:#4C3D19;padding:14px 4px;text-align:center}
</style>
@endpush

@section('content')
  @php $isPimpinan = (auth()->user()->role ?? 'petugas') === 'pimpinan'; @endphp
  <div class="hero-wrap">
    <div class="role-badge {{ $isPimpinan ? 'pimpinan' : '' }}">
      Panel {{ $isPimpinan ? 'Pimpinan' : 'Petugas' }}
    </div>
    <h1>Selamat Datang, {{ auth()->user()->name ?? ($isPimpinan ? 'Pimpinan' : 'Petugas') }}</h1>
    <p>
      {{ $isPimpinan
          ? 'Pantau laporan dan ringkasan distribusi hasil tanam SiPanen langsung dari database.'
          : 'Kelola pencatatan dan distribusi hasil tanam SiPanen dari menu sebelah kiri.' }}
    </p>
  </div>

  <div class="stats-grid" aria-live="polite">
    <div class="stat-card">
      <div class="stat-label">Total Pesanan</div>
      <div class="stat-val" id="stat-pesanan">...</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Total Volume (kg)</div>
      <div class="stat-val" id="stat-kg">...</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Pengecer Terdaftar</div>
      <div class="stat-val" id="stat-pengecer">...</div>
    </div>
  </div>

  <div class="panel-card">
    <div class="panel-head">
      <h2>Daftar Pesanan Distribusi</h2>
      <div class="head-actions">
        <button type="button" class="btn-sm" onclick="muatData()">Muat Ulang</button>
        @if(!$isPimpinan)
          <a href="{{ route('pesanan.tambah') }}" class="btn-sm primary">+ Tambah Pesanan</a>
        @endif
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Kode</th>
            <th>Pengecer</th>
            <th>Petani</th>
            <th>Komoditas</th>
            <th>Jumlah</th>
            <th>Tgl Pesan</th>
            <th>Status</th>
            @if(!$isPimpinan)
              <th>Aksi</th>
            @endif
          </tr>
        </thead>
        <tbody id="tbody-pesanan">
          <tr>
            <td colspan="{{ $isPimpinan ? 7 : 8 }}" class="muted-note">Memuat data dari database...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('scripts')
<script>
const isPimpinan = @json($isPimpinan);
const apiRingkasan = "{{ route('api.ringkasan', [], false) }}";
const apiPesanan = "{{ route('api.pesanan.index', [], false) }}";

function formatAngka(n) {
  return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(Number(n) || 0);
}

async function muatData() {
  if (typeof axios === 'undefined') {
    window.showFlash('error', 'Axios gagal dimuat. Periksa koneksi internet Anda.');
    return;
  }

  const tbody = document.getElementById('tbody-pesanan');
  try {
    const [resRingkasan, resPesanan] = await Promise.all([
      axios.get(apiRingkasan),
      axios.get(apiPesanan),
    ]);

    const stat = (resRingkasan.data && resRingkasan.data.data) || {};
    document.getElementById('stat-pesanan').textContent = formatAngka(stat.total_pesanan);
    document.getElementById('stat-kg').textContent = formatAngka(stat.total_kg);
    document.getElementById('stat-pengecer').textContent = formatAngka(stat.total_pengecer);

    const items = (resPesanan.data && resPesanan.data.data) || [];
    tbody.innerHTML = '';

    if (items.length === 0) {
      const tr = document.createElement('tr');
      const td = document.createElement('td');
      td.colSpan = isPimpinan ? 7 : 8;
      td.className = 'muted-note';
      td.textContent = (resPesanan.data && resPesanan.data.warning) || 'Belum ada data pesanan di database.';
      tr.append(td);
      tbody.append(tr);
      return;
    }

    items.forEach(item => {
      const tr = document.createElement('tr');

      const cols = [
        item.kode || '-',
        item.pengecer_nama || '-',
        item.petani_nama || '-',
        item.komoditas_nama || '-',
        formatAngka(item.jumlah_pesan) + ' kg',
        item.tanggal_pesan || '-',
      ];

      cols.forEach(val => {
        const td = document.createElement('td');
        td.textContent = val;
        tr.append(td);
      });

      const tdStatus = document.createElement('td');
      const pill = document.createElement('span');
      pill.className = 'status-pill ' + (item.status || 'baru');
      pill.textContent = item.status || 'baru';
      tdStatus.append(pill);
      tr.append(tdStatus);

      if (!isPimpinan) {
        const tdAksi = document.createElement('td');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn-del';
        btn.textContent = 'Hapus';
        btn.onclick = () => hapusPesanan(item.id, btn);
        tdAksi.append(btn);
        tr.append(tdAksi);
      }

      tbody.append(tr);
    });
  } catch (err) {
    if (err.response && err.response.status === 401) {
      window.location.href = '/login';
      return;
    }
    const msg = (err.response && err.response.data && err.response.data.message)
      || 'Gagal memuat data dari API.';
    window.showFlash('error', msg);
  }
}

async function hapusPesanan(id, btn) {
  if (!confirm('Hapus pesanan distribusi ini dari database?')) return;
  btn.disabled = true;
  btn.textContent = '...';
  try {
    const res = await axios.delete(apiPesanan + '/' + encodeURIComponent(id));
    window.showFlash('success', (res.data && res.data.message) || 'Pesanan dihapus.');
    await muatData();
  } catch (err) {
    if (err.response && err.response.status === 401) {
      window.location.href = '/login';
      return;
    }
    window.showFlash('error', (err.response && err.response.data && err.response.data.message) || 'Gagal menghapus pesanan.');
    btn.disabled = false;
    btn.textContent = 'Hapus';
  }
}

muatData();
</script>
@endpush
