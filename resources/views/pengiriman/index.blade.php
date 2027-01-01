@extends('layouts.app')

@section('title', 'Pengiriman')

@push('styles')
<style>
.card{width:min(860px,100%);background:#F6EFE2;border:1.5px solid #35402426;border-radius:18px;padding:22px 20px;box-shadow:0 14px 36px #35402416;text-align:left}
.card h2{font-family:Georgia,serif;font-weight:normal;font-size:22px;margin:0 0 14px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
.card label{display:block;font-size:13px;font-weight:600}
.card input,.card select{width:100%;margin-top:6px;padding:10px 12px;border-radius:10px;border:1.5px solid #C6B799;background:#FFFDF8;color:#354024;font:15px system-ui}
.btn{margin:14px 8px 0 0;padding:10px 16px;border-radius:10px;border:1.5px solid #C6B799;background:#FFFDF8;color:#354024;font:600 14px system-ui;cursor:pointer}
.btn.utama{background:#354024;border-color:#354024;color:#FFF9ED}
.btn:disabled{opacity:.6}
td .btn{margin:0 6px 0 0;padding:5px 10px;font-size:12px}
.tabel{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:14px;min-width:640px}
th,td{padding:10px;border-bottom:1px solid #3540241c;text-align:left}
</style>
@endpush

@section('content')
  <div class="card">
    <h2 id="judul">Tambah armada</h2>
    <form id="form-armada">
      <div class="grid">
        <label>Plat nomor<input name="plat_nomor" maxlength="15" required></label>
        <label>Jenis kendaraan<input name="jenis" maxlength="40" placeholder="Pikap, truk engkel" required></label>
        <label>Nama sopir<input name="nama_sopir" maxlength="80" required></label>
        <label>Kapasitas (kg)<input type="number" name="kapasitas_kg" min="1" step="0.01" required></label>
        <label>Status
          <select name="status">
            <option value="tersedia">Tersedia</option>
            <option value="dipakai">Dipakai</option>
            <option value="perawatan">Perawatan</option>
          </select>
        </label>
      </div>
      <button class="btn utama" id="simpan">Simpan armada</button>
      <button class="btn" type="reset">Batal</button>
    </form>
  </div>

  <div class="card">
    <h2>Daftar armada</h2>
    <div class="tabel">
      <table>
        <thead><tr><th>Plat</th><th>Jenis</th><th>Sopir</th><th>Kapasitas</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody id="isi"><tr><td colspan="6">Memuat data...</td></tr></tbody>
      </table>
    </div>
  </div>
@endsection

@push('scripts')
<script>
const api = "{{ route('api.armada.index', [], false) }}";
const form = document.getElementById('form-armada');
let editId = null;

function pesanGalat(e) {
  const d = e.response?.data;
  return d?.errors ? Object.values(d.errors).flat().join(' ') : (d?.message || 'Gagal menghubungi server.');
}

function tombol(teks, aksi) {
  const b = document.createElement('button');
  b.type = 'button';
  b.className = 'btn';
  b.textContent = teks;
  b.onclick = aksi;
  return b;
}

async function muat() {
  const isi = document.getElementById('isi');
  try {
    const { data } = await axios.get(api);
    isi.innerHTML = data.data.length ? '' : '<tr><td colspan="6">Belum ada armada. Isi formulir di atas.</td></tr>';
    data.data.forEach(a => {
      const tr = isi.insertRow();
      [a.plat_nomor, a.jenis, a.nama_sopir, Number(a.kapasitas_kg).toLocaleString('id-ID') + ' kg', a.status]
        .forEach(v => tr.insertCell().textContent = v);
      tr.insertCell().append(
        tombol('Ubah', () => {
          editId = a.id;
          ['plat_nomor', 'jenis', 'nama_sopir', 'kapasitas_kg', 'status'].forEach(k => form.elements[k].value = a[k]);
          document.getElementById('judul').textContent = 'Ubah armada';
          form.scrollIntoView();
        }),
        tombol('Hapus', async () => {
          if (!confirm('Hapus armada ' + a.plat_nomor + '?')) return;
          try {
            const res = await axios.delete(api + '/' + a.id);
            window.showFlash('success', res.data.message);
            form.reset();
            muat();
          } catch (e) { window.showFlash('error', pesanGalat(e)); }
        })
      );
    });
  } catch (e) { window.showFlash('error', pesanGalat(e)); }
}

form.addEventListener('reset', () => {
  editId = null;
  document.getElementById('judul').textContent = 'Tambah armada';
});

form.addEventListener('submit', async e => {
  e.preventDefault();
  const btn = document.getElementById('simpan');
  btn.disabled = true;
  try {
    const body = Object.fromEntries(new FormData(form));
    const res = editId ? await axios.put(api + '/' + editId, body) : await axios.post(api, body);
    window.showFlash('success', res.data.message);
    form.reset();
    muat();
  } catch (err) {
    window.showFlash('error', pesanGalat(err));
  } finally {
    btn.disabled = false;
  }
});

muat();
</script>
@endpush
