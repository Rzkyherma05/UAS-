@extends('layouts.app')

@section('title', 'Tambah Pesanan')

@push('styles')
<style>
.card-form{
  width:min(560px,100%);background:#F6EFE2;border:1.5px solid #35402426;
  border-radius:20px;padding:28px 26px;box-shadow:0 18px 42px #3540241f;
  text-align:left;
}
.card-form h2{
  font-family:Georgia,serif;font-weight:normal;font-size:28px;
  margin:0 0 6px;color:#354024;letter-spacing:-0.5px;
}
.card-sub{font-size:14px;color:#4C3D19;margin:0 0 20px}
.field{margin-bottom:14px}
.field label{display:block;font-size:13px;font-weight:600;color:#354024;margin-bottom:6px}
.field input,.field select{
  width:100%;padding:10px 12px;border-radius:10px;border:1.5px solid #C6B799;
  background:#FFFDF8;color:#354024;font:15px system-ui;outline:none;transition:border-color .2s;
}
.field input:focus,.field select:focus{border-color:#354024}
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:520px){.grid-2{grid-template-columns:1fr}}
.err-text{color:#9b2c1a;font-size:12px;margin-top:4px;display:block;min-height:15px}
.form-actions{display:flex;gap:10px;margin-top:14px;flex-wrap:wrap}
.btn-primary{
  flex:1;min-width:140px;padding:11px 16px;border:0;border-radius:10px;
  background:#354024;color:#FFF9ED;font:600 14px system-ui;cursor:pointer;transition:background .2s,opacity .2s;
}
.btn-primary:hover:not(:disabled){background:#465530}
.btn-primary:disabled{opacity:.65;cursor:not-allowed}
.btn-secondary{
  padding:11px 16px;border-radius:10px;border:1.5px solid #C6B799;
  background:transparent;color:#354024;font:600 14px system-ui;text-decoration:none;
  display:inline-flex;align-items:center;justify-content:center;
}
.btn-secondary:hover{background:#E5D7C4}
</style>
@endpush

@section('content')
  <div class="card-form">
    <h2>Tambah Pesanan Distribusi</h2>
    <p class="card-sub">Khusus Petugas — data langsung disimpan ke tabel <code>pesanan</code> via Axios API.</p>

    <form id="form-pesanan">
      <div class="field">
        <label for="pengecer_id">Pengecer</label>
        <select id="pengecer_id" name="pengecer_id" required>
          <option value="">Memuat data pengecer...</option>
        </select>
        <span class="err-text" id="err-pengecer_id"></span>
      </div>

      <div class="field">
        <label for="petani_id">Petani</label>
        <select id="petani_id" name="petani_id" required>
          <option value="">Memuat data petani...</option>
        </select>
        <span class="err-text" id="err-petani_id"></span>
      </div>

      <div class="field">
        <label for="komoditas_id">Komoditas</label>
        <select id="komoditas_id" name="komoditas_id" required>
          <option value="">Memuat data komoditas...</option>
        </select>
        <span class="err-text" id="err-komoditas_id"></span>
      </div>

      <div class="grid-2">
        <div class="field">
          <label for="jumlah_pesan">Jumlah Pesan (kg)</label>
          <input type="number" id="jumlah_pesan" name="jumlah_pesan" min="0.01" step="0.01" placeholder="Contoh: 100" required>
          <span class="err-text" id="err-jumlah_pesan"></span>
        </div>
        <div class="field">
          <label for="tanggal_pesan">Tanggal Pesan</label>
          <input type="date" id="tanggal_pesan" name="tanggal_pesan" value="{{ date('Y-m-d') }}" required>
          <span class="err-text" id="err-tanggal_pesan"></span>
        </div>
      </div>

      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="baru" selected>Baru</option>
          <option value="sebagian">Sebagian</option>
          <option value="selesai">Selesai</option>
          <option value="batal">Batal</option>
        </select>
        <span class="err-text" id="err-status"></span>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary" id="btn-simpan">Simpan Pesanan</button>
        <a href="{{ route('beranda') }}" class="btn-secondary">Kembali ke Beranda</a>
      </div>
    </form>
  </div>
@endsection

@push('scripts')
<script>
const apiMaster = "{{ route('api.master', [], false) }}";
const apiStore = "{{ route('api.pesanan.store', [], false) }}";
const fields = ['pengecer_id', 'petani_id', 'komoditas_id', 'jumlah_pesan', 'tanggal_pesan', 'status'];

function bersihkanError() {
  fields.forEach(f => {
    const el = document.getElementById('err-' + f);
    if (el) el.textContent = '';
  });
}

function isiSelect(id, list, placeholderKosong) {
  const sel = document.getElementById(id);
  sel.innerHTML = '';
  const def = document.createElement('option');
  def.value = '';
  def.textContent = list.length ? '-- Pilih --' : placeholderKosong;
  sel.append(def);
  list.forEach(item => {
    const opt = document.createElement('option');
    opt.value = item.id;
    opt.textContent = item.nama;
    sel.append(opt);
  });
}

async function muatMaster() {
  if (typeof axios === 'undefined') return;
  try {
    const res = await axios.get(apiMaster);
    const data = (res.data && res.data.data) || {};
    isiSelect('pengecer_id', data.pengecer || [], 'Belum ada data di tabel pengecer');
    isiSelect('petani_id', data.petani || [], 'Belum ada data di tabel petani');
    isiSelect('komoditas_id', data.komoditas || [], 'Belum ada data di tabel komoditas');
  } catch (err) {
    if (err.response && err.response.status === 401) {
      window.location.href = '/login';
    }
  }
}

document.getElementById('form-pesanan').addEventListener('submit', async function (e) {
  e.preventDefault();
  if (typeof axios === 'undefined') {
    window.showFlash('error', 'Axios gagal dimuat. Periksa koneksi internet Anda.');
    return;
  }

  bersihkanError();
  window.showFlash('', '');

  const btn = document.getElementById('btn-simpan');
  btn.disabled = true;
  btn.textContent = 'Menyimpan...';

  const payload = {
    pengecer_id: document.getElementById('pengecer_id').value,
    petani_id: document.getElementById('petani_id').value,
    komoditas_id: document.getElementById('komoditas_id').value,
    jumlah_pesan: document.getElementById('jumlah_pesan').value,
    tanggal_pesan: document.getElementById('tanggal_pesan').value,
    status: document.getElementById('status').value,
  };

  try {
    const res = await axios.post(apiStore, payload);
    window.showFlash('success', (res.data && res.data.message) || 'Pesanan berhasil disimpan.');
    document.getElementById('form-pesanan').reset();
    document.getElementById('tanggal_pesan').value = "{{ date('Y-m-d') }}";
  } catch (err) {
    const status = err.response ? err.response.status : 0;
    const data = err.response ? err.response.data : null;

    if (status === 401) {
      window.location.href = '/login';
      return;
    }

    if (status === 422 && data && data.errors) {
      Object.keys(data.errors).forEach(key => {
        const el = document.getElementById('err-' + key);
        if (el && Array.isArray(data.errors[key]) && data.errors[key].length > 0) {
          el.textContent = data.errors[key][0];
        }
      });
    }

    window.showFlash(
      'error',
      (data && data.message) || (status === 419 ? 'Sesi kedaluwarsa (419). Muat ulang halaman.' : 'Gagal menyimpan pesanan.')
    );
  } finally {
    btn.disabled = false;
    btn.textContent = 'Simpan Pesanan';
  }
});

muatMaster();
</script>
@endpush
