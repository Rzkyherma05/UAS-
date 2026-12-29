@extends('layouts.app')

@section('title', 'Tambah Pesanan')

@push('styles')
<style>
.card-form{
  width:min(540px,100%);background:#F6EFE2;border:1.5px solid #35402426;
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
.field input,.field textarea{
  width:100%;padding:10px 12px;border-radius:10px;border:1.5px solid #C6B799;
  background:#FFFDF8;color:#354024;font:15px system-ui;outline:none;transition:border-color .2s;
}
.field input:focus,.field textarea:focus{border-color:#354024}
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
.recent-box{
  width:min(540px,100%);background:#F6EFE2;border:1.5px solid #35402422;
  border-radius:16px;padding:18px 20px;text-align:left;margin-top:6px;
}
.recent-box h3{font-family:Georgia,serif;font-weight:normal;font-size:19px;margin:0 0 10px;color:#354024}
.recent-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:8px}
.recent-item{
  padding:9px 12px;border-radius:10px;background:#FFFDF8;border:1px solid #35402418;
  font-size:13px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;
}
.recent-item strong{color:#354024}
.recent-meta{color:#4C3D19}
</style>
@endpush

@section('content')
  <div class="card-form">
    <h2>Tambah Pesanan Distribusi</h2>
    <p class="card-sub">Khusus Petugas — dikirim ke REST API via Axios tanpa memuat ulang halaman.</p>

    <form id="form-pesanan">
      <div class="field">
        <label for="nama_penerima">Nama Penerima / Mitra</label>
        <input type="text" id="nama_penerima" name="nama_penerima" placeholder="Contoh: Pasar Induk / Koperasi Tani" required>
        <span class="err-text" id="err-nama_penerima"></span>
      </div>

      <div class="field">
        <label for="komoditas">Komoditas</label>
        <input type="text" id="komoditas" name="komoditas" placeholder="Contoh: Beras Pandan Wangi" required>
        <span class="err-text" id="err-komoditas"></span>
      </div>

      <div class="grid-2">
        <div class="field">
          <label for="jumlah_kg">Jumlah (kg)</label>
          <input type="number" id="jumlah_kg" name="jumlah_kg" min="1" step="0.5" placeholder="Contoh: 100" required>
          <span class="err-text" id="err-jumlah_kg"></span>
        </div>
        <div class="field">
          <label for="tanggal_kirim">Tanggal Kirim</label>
          <input type="date" id="tanggal_kirim" name="tanggal_kirim" value="{{ date('Y-m-d') }}" required>
          <span class="err-text" id="err-tanggal_kirim"></span>
        </div>
      </div>

      <div class="field">
        <label for="catatan">Catatan (Opsional)</label>
        <textarea id="catatan" name="catatan" rows="3" placeholder="Alamat pengiriman atau catatan tambahan..."></textarea>
        <span class="err-text" id="err-catatan"></span>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary" id="btn-simpan">Simpan Pesanan</button>
        <a href="{{ route('beranda') }}" class="btn-secondary">Kembali ke Beranda</a>
      </div>
    </form>
  </div>

  <div class="recent-box">
    <h3>3 Pesanan Terbaru</h3>
    <ul class="recent-list" id="recent-list">
      <li class="recent-meta">Memuat data dari API...</li>
    </ul>
  </div>
@endsection

@push('scripts')
<script>
const apiStore = "{{ route('api.pesanan.store', [], false) }}";
const apiIndex = "{{ route('api.pesanan.index', [], false) }}";
const fields = ['nama_penerima', 'komoditas', 'jumlah_kg', 'tanggal_kirim', 'catatan'];

function bersihkanError() {
  fields.forEach(f => {
    const el = document.getElementById('err-' + f);
    if (el) el.textContent = '';
  });
}

async function muatTerbaru() {
  if (typeof axios === 'undefined') return;
  const list = document.getElementById('recent-list');
  try {
    const res = await axios.get(apiIndex);
    const items = ((res.data && res.data.data) || []).slice(0, 3);
    list.innerHTML = '';

    if (items.length === 0) {
      const li = document.createElement('li');
      li.className = 'recent-meta';
      li.textContent = 'Belum ada pesanan tersimpan.';
      list.append(li);
      return;
    }

    items.forEach(item => {
      const li = document.createElement('li');
      li.className = 'recent-item';

      const kiri = document.createElement('span');
      const strong = document.createElement('strong');
      strong.textContent = item.nama_penerima || '-';
      kiri.append(strong, document.createTextNode(' — ' + (item.komoditas || '-')));

      const kanan = document.createElement('span');
      kanan.className = 'recent-meta';
      kanan.textContent = (item.jumlah_kg || 0) + ' kg • ' + (item.tanggal_kirim || '-');

      li.append(kiri, kanan);
      list.append(li);
    });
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
    nama_penerima: document.getElementById('nama_penerima').value.trim(),
    komoditas: document.getElementById('komoditas').value.trim(),
    jumlah_kg: document.getElementById('jumlah_kg').value,
    tanggal_kirim: document.getElementById('tanggal_kirim').value,
    catatan: document.getElementById('catatan').value.trim(),
  };

  try {
    const res = await axios.post(apiStore, payload);
    window.showFlash('success', (res.data && res.data.message) || 'Pesanan berhasil disimpan.');
    document.getElementById('form-pesanan').reset();
    document.getElementById('tanggal_kirim').value = "{{ date('Y-m-d') }}";
    await muatTerbaru();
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

muatTerbaru();
</script>
@endpush
