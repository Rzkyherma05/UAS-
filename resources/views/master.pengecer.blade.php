@extends('layouts.app') {{-- Memakai layout utama aplikasi --}}

@section('content')
<div class="container py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h4 class="mb-0">Master Pengecer (Orang 3)</h4>
        {{-- Tombol pindah mode: daftar/cari, tambah/edit, dan ringkasan --}}
        <div class="btn-group">
            <button type="button" class="btn btn-primary btn-sm" onclick="setMode('daftar')">Daftar & Cari</button>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="setMode('tambah')">Tambah</button>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="setMode('ringkasan')">Ringkasan</button>
        </div>
    </div>

    {{-- Kotak notifikasi sukses/gagal --}}
    <div id="alertBox" class="alert d-none"></div>

    {{-- Form tambah & ubah data pengecer --}}
    <div class="card mb-3 d-none" id="formCard">
        <div class="card-body">
            <form id="pengecerForm" class="row g-2">
                <input type="hidden" id="pengecerId">
                <div class="col-md-3"><input type="text" class="form-control" id="nama_toko" placeholder="Nama Toko" required></div>
                <div class="col-md-3"><input type="text" class="form-control" id="pemilik" placeholder="Pemilik" required></div>
                <div class="col-md-3"><input type="text" class="form-control" id="wilayah" placeholder="Wilayah" required></div>
                <div class="col-md-3"><input type="text" class="form-control" id="no_hp" placeholder="No. HP" required></div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="resetForm()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter pencarian & wilayah --}}
    <div class="row g-2 mb-3" id="filterBar">
        <div class="col-md-7"><input type="text" id="searchInput" class="form-control" placeholder="Cari nama toko, pemilik, wilayah..." oninput="loadData()"></div>
        <div class="col-md-5">
            <select id="wilayahSelect" class="form-select" onchange="loadData()">
                <option value="">Semua Wilayah</option>
            </select>
        </div>
    </div>

    {{-- Area tabel utama (diisi lewat Axios) --}}
    <div class="card">
        <div class="card-body table-responsive" id="tableContainer">Memuat...</div>
    </div>

    {{-- Panel riwayat pesanan per pengecer --}}
    <div class="card mt-3 d-none" id="riwayatCard">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <strong id="riwayatTitle">Riwayat Pesanan</strong>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('riwayatCard').classList.add('d-none')">Tutup</button>
            </div>
            <div id="riwayatBody" class="table-responsive"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
// Pasang CSRF token untuk request Axios
const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
if (csrf) axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;

const API = {
    data: "{{ route('pengecer.data') }}",
    store: "{{ route('pengecer.store') }}",
    ringkasan: "{{ route('pengecer.ringkasan') }}",
};

function notify(msg, type = 'success') {
    const el = document.getElementById('alertBox');
    el.className = `alert alert-${type}`;
    el.textContent = msg;
    el.classList.remove('d-none');
}

function setMode(mode) {
    document.getElementById('formCard').classList.toggle('d-none', mode !== 'tambah');
    document.getElementById('filterBar').classList.toggle('d-none', mode === 'ringkasan');
    if (mode === 'ringkasan') loadRingkasan();
    else loadData();
}

function resetForm() {
    document.getElementById('pengecerId').value = '';
    document.getElementById('pengecerForm').reset();
    setMode('daftar');
}

// Ambil daftar pengecer + daftar wilayah
async function loadData() {
    try {
        const res = await axios.get(API.data, {
            params: {
                search: document.getElementById('searchInput').value,
                wilayah: document.getElementById('wilayahSelect').value,
            }
        });
        const sel = document.getElementById('wilayahSelect');
        const cur = sel.value;
        sel.innerHTML = '<option value="">Semua Wilayah</option>';
        (res.data.wilayah_list || []).forEach(w => {
            sel.innerHTML += `<option value="${esc(w)}" ${w === cur ? 'selected' : ''}>${esc(w)}</option>`;
        });

        const rows = res.data.data || [];
        document.getElementById('tableContainer').innerHTML = rows.length
            ? `<table class="table table-bordered table-striped mb-0"><thead><tr><th>#</th><th>Toko</th><th>Pemilik</th><th>Wilayah</th><th>No. HP</th><th>Aksi</th></tr></thead><tbody>${
                rows.map((r, i) => `<tr>
                    <td>${i + 1}</td><td>${esc(r.nama_toko)}</td><td>${esc(r.pemilik)}</td><td>${esc(r.wilayah)}</td><td>${esc(r.no_hp)}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editItem(${r.id})">Ubah</button>
                        <button class="btn btn-danger btn-sm" onclick="hapusItem(${r.id})">Hapus</button>
                        <button class="btn btn-info btn-sm" onclick="lihatRiwayat(${r.id})">Riwayat</button>
                    </td>
                </tr>`).join('')
            }</tbody></table>`
            : '<p class="text-muted mb-0">Belum ada data.</p>';
    } catch (e) {
        notify(e.response?.data?.message || 'Gagal memuat data.', 'danger');
    }
}

// Ambil ringkasan pesanan & pengiriman per pengecer
async function loadRingkasan() {
    try {
        const res = await axios.get(API.ringkasan);
        const rows = res.data || [];
        document.getElementById('tableContainer').innerHTML = rows.length
            ? `<table class="table table-bordered table-striped mb-0"><thead><tr><th>Toko</th><th>Wilayah</th><th>Pesanan</th><th>Dipesan</th><th>Terkirim</th><th>Sisa</th><th>%</th></tr></thead><tbody>${
                rows.map(r => `<tr>
                    <td>${esc(r.nama_toko)}</td><td>${esc(r.wilayah)}</td><td>${r.total_pesanan}</td>
                    <td>${r.total_kg_dipesan}</td><td>${r.total_kg_terkirim}</td><td>${r.sisa_kg}</td><td>${r.persentase}%</td>
                </tr>`).join('')
            }</tbody></table>`
            : '<p class="text-muted mb-0">Belum ada ringkasan.</p>';
    } catch (e) {
        notify(e.response?.data?.message || 'Gagal memuat ringkasan.', 'danger');
    }
}

async function editItem(id) {
    const res = await axios.get(`/pengecer/${id}`);
    const d = res.data;
    pengecerId.value = d.id;
    nama_toko.value = d.nama_toko;
    pemilik.value = d.pemilik;
    wilayah.value = d.wilayah;
    no_hp.value = d.no_hp;
    setMode('tambah');
}

async function hapusItem(id) {
    if (!confirm('Hapus pengecer ini?')) return;
    await axios.delete(`/pengecer/${id}`);
    notify('Terhapus.');
    loadData();
}

async function lihatRiwayat(id) {
    const res = await axios.get(`/pengecer/${id}/riwayat`);
    const card = document.getElementById('riwayatCard');
    document.getElementById('riwayatTitle').textContent = `Riwayat - ${res.data.pengecer.nama_toko}`;
    const list = res.data.pesanan || [];
    document.getElementById('riwayatBody').innerHTML = list.length
        ? `<table class="table table-sm table-bordered mb-0"><thead><tr><th>Kode</th><th>Jumlah</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>${
            list.map(p => `<tr><td>${esc(p.kode ?? p.id)}</td><td>${p.jumlah_pesan ?? '-'}</td><td>${esc(p.tanggal_pesan ?? '-')}</td><td>${esc(p.status ?? '-')}</td></tr>`).join('')
        }</tbody></table>`
        : `<p class="text-muted mb-0">${esc(res.data.catatan || 'Belum ada pesanan.')}</p>`;
    card.classList.remove('d-none');
}

// Simpan data baru atau hasil edit
document.getElementById('pengecerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = pengecerId.value;
    const payload = { nama_toko: nama_toko.value, pemilik: pemilik.value, wilayah: wilayah.value, no_hp: no_hp.value };
    try {
        if (id) await axios.put(`/pengecer/${id}`, payload);
        else await axios.post(API.store, payload);
        notify('Tersimpan.');
        resetForm();
    } catch (err) {
        const errs = err.response?.data?.errors;
        notify(errs ? Object.values(errs).flat().join(' ') : (err.response?.data?.message || 'Gagal simpan.'), 'danger');
    }
});

// Cegah XSS saat render teks ke HTML
function esc(v) {
    const d = document.createElement('div');
    d.textContent = v ?? '';
    return d.innerHTML;
}

loadData();
</script>
@endsection

<style>
  /* 1. Kartu & bentuk input/tombol */
  .halaman-pengecer {
    max-width: 900px;
    margin: 24px auto;
    padding: 20px 24px;
    background: rgba(255, 255, 255, 0.92);
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
  }
  .halaman-pengecer input,
  .halaman-pengecer select,
  .halaman-pengecer button {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
  }

  /* 2. Sejajarkan form, tab, filter & area tabel/riwayat */
  .halaman-pengecer form,
  .halaman-pengecer .tab-menu,
  .halaman-pengecer .filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
  }
  .halaman-pengecer table,
  .halaman-pengecer .riwayat-box {
    width: 100%;
    margin-top: 14px;
    border-collapse: collapse;
  }
</style>