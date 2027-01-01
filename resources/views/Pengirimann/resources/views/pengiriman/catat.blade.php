@extends('layouts.app')

@section('title', 'Catat Pengiriman')

@push('styles')
<style>
.kirim-page{width:min(760px,100%);text-align:left}
.kirim-page h1{font-size:clamp(30px,4vw,42px)}
.kirim-card{margin-top:20px;background:#F6EFE2;border:1px solid #35402420;border-radius:18px;padding:25px;box-shadow:0 10px 28px #35402412}
.kirim-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.kirim-grid label{display:flex;flex-direction:column;gap:7px;font-size:13px;font-weight:600}
.kirim-grid .penuh{grid-column:1/-1}
.kirim-grid input,.kirim-grid select{width:100%;padding:11px 12px;border:1px solid #C6B799;border-radius:9px;background:#FFFDF8;color:#354024;font:16px system-ui}
.kirim-grid :focus-visible{outline:2px solid #8B4513}
.batas{display:grid;grid-template-columns:repeat(3,1fr);margin:0;border-block:1px solid #35402426}
.batas div{padding:12px 10px}
.batas div+div{border-left:1px solid #35402426}
.batas dt{font-size:12px;color:#4C3D19}
.batas dd{margin:4px 0 0;font:24px Georgia,serif}
.batas .lewat{background:#f8dfd9;color:#8c2414}
.kirim-btn{margin-top:18px;border:0;border-radius:9px;padding:11px 18px;background:#354024;color:#FFF9ED;font:600 14px system-ui;cursor:pointer}
.kirim-btn:disabled{opacity:.6}
@media(max-width:560px){.kirim-grid,.batas{grid-template-columns:1fr}.batas div+div{border-left:0;border-top:1px solid #35402426}}
</style>
@endpush

@section('content')
<div class="kirim-page">
    <h1>Catat Pengiriman</h1>
    <p>Pilih pesanan dan kendaraan, lalu isi jumlah yang dikirim.</p>

    <form id="form-kirim" class="kirim-card">
        <div class="kirim-grid">
            <label class="penuh">Pesanan
                <select name="pesanan_id" required><option value="">Memuat pesanan...</option></select>
            </label>
            <label class="penuh">Kendaraan
                <select name="kendaraan_id" required><option value="">Memuat kendaraan...</option></select>
            </label>
            <dl class="batas penuh" aria-live="polite">
                <div><dt>Sisa pesanan</dt><dd id="batas-sisa">-</dd></div>
                <div><dt>Stok petani</dt><dd id="batas-stok">-</dd></div>
                <div><dt>Kapasitas kendaraan</dt><dd id="batas-muat">-</dd></div>
            </dl>
            <label>Jumlah kirim (kg)
                <input name="jumlah_kirim" type="number" min="0.01" step="0.01" required>
            </label>
            <label>Tanggal kirim
                <input name="tanggal_kirim" type="date" value="{{ now('Asia/Jakarta')->toDateString() }}" required>
            </label>
        </div>
        <button class="kirim-btn">Catat pengiriman</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('form-kirim');
    const { pesanan_id: pilihPesanan, kendaraan_id: pilihKendaraan, jumlah_kirim: jumlah } = form.elements;
    let data = { pesanan: [], kendaraan: [] };

    function isi(select, rows, awal, label) {
        const lama = select.value;
        select.replaceChildren(new Option(awal, ''), ...rows.map((r) => new Option(label(r), r.id)));
        select.value = lama;
    }

    // Tombol tetap aktif walau melebihi batas, supaya penolakan tercatat di log.
    function tampilBatas() {
        const p = data.pesanan.find((r) => r.id == pilihPesanan.value);
        const k = data.kendaraan.find((r) => r.id == pilihKendaraan.value);
        [['batas-sisa', p?.sisa], ['batas-stok', p?.stok], ['batas-muat', k?.kapasitas_kg]].forEach(([id, batas]) => {
            const el = document.getElementById(id);
            el.textContent = batas === undefined ? '-' : SiPanen.angka(batas) + ' kg';
            el.parentElement.classList.toggle('lewat', batas !== undefined && Number(jumlah.value) > batas);
        });
    }

    async function muat() {
        try {
            data = (await axios.get('/api/pengiriman/form')).data.data;
            isi(pilihPesanan, data.pesanan, data.pesanan.length ? 'Pilih pesanan' : 'Belum ada pesanan',
                (p) => `${p.kode}: ${p.komoditas} dari ${p.petani} (${p.status})`);
            isi(pilihKendaraan, data.kendaraan, data.kendaraan.length ? 'Pilih kendaraan' : 'Belum ada kendaraan',
                (k) => `${k.plat_nomor}, ${k.jenis} (${k.status})`);
            tampilBatas();
        } catch (e) {
            SiPanen.notif(SiPanen.galat(e), 'danger');
        }
    }

    form.addEventListener('input', tampilBatas);
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const tombol = e.submitter;
        tombol.disabled = true;
        try {
            const res = await axios.post('/api/pengiriman', Object.fromEntries(new FormData(form)));
            window.showFlash('success', res.data.message);
            jumlah.value = '';
            await muat();
        } catch (err) {
            const d = err.response?.data;
            window.showFlash('error', d?.errors ? Object.values(d.errors).flat().join(' ') : (d?.message || 'Gagal menyimpan pengiriman.'));
        } finally {
            tombol.disabled = false;
        }
    });

    muat();
})();
</script>
@endpush
