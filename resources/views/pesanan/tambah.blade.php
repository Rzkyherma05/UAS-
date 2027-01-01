@extends('layouts.app')

@section('title', 'Buat Pesanan')

@push('styles')
<style>
.pesanan-page{width:min(760px,100%);margin:0 auto;text-align:left}
.pesanan-head{margin-bottom:22px}
.pesanan-head h1{font-size:clamp(30px,4vw,42px);color:#354024}
.pesanan-card{background:#F6EFE2;border:1px solid #35402420;border-radius:18px;padding:25px;box-shadow:0 10px 28px #35402412}
.pesanan-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.pesanan-field{display:flex;flex-direction:column;gap:7px;margin-bottom:16px}
.pesanan-field.full{grid-column:1/-1}
.pesanan-field label{font-size:13px;font-weight:650;color:#354024}
.pesanan-field input,.pesanan-field select{width:100%;padding:11px 12px;border:1px solid #C6B799;border-radius:9px;background:#FFFDF8;color:#354024;font:inherit}
.pesanan-field input:focus,.pesanan-field select:focus{outline:2px solid #8B451344;border-color:#8B4513}
.pesanan-help{font-size:12px;color:#6b624d}
.pesanan-alert{display:none;padding:12px 14px;border-radius:9px;margin-bottom:16px;font-size:13px}
.pesanan-alert.show{display:block}.pesanan-alert.error{background:#f8dfd9;color:#8c2414}.pesanan-alert.success{background:#e4edd8;color:#283d19}
.pesanan-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:8px}
.pesanan-btn{border:0;border-radius:9px;padding:11px 18px;font-weight:650;cursor:pointer}
.pesanan-btn.primary{background:#354024;color:#FFF9ED}.pesanan-btn.secondary{background:#fffdf8;border:1px solid #C6B799;color:#354024}
@media(max-width:600px){.pesanan-grid{grid-template-columns:1fr}.pesanan-field.full{grid-column:auto}.pesanan-card{padding:18px}}
</style>
@endpush

@section('content')
<div class="pesanan-page">
    <div class="pesanan-head">
        <span class="role-badge">Manajemen Pesanan</span>
        <h1>Buat Pesanan</h1>
        <p>Catat permintaan hasil panen dari pengecer kepada petani.</p>
    </div>

    <div class="pesanan-card">
        <div id="pesanan-alert" class="pesanan-alert" role="alert"></div>
        <form id="form-pesanan">
            <div class="pesanan-grid">
                <div class="pesanan-field full">
                    <label for="pengecer_id">Pengecer *</label>
                    <select id="pengecer_id" name="pengecer_id" required><option value="">Memuat pengecer...</option></select>
                    <span class="pesanan-help">Toko yang melakukan pemesanan.</span>
                </div>
                <div class="pesanan-field full">
                    <label for="petani_id">Petani *</label>
                    <select id="petani_id" name="petani_id" required><option value="">Memuat petani...</option></select>
                </div>
                <div class="pesanan-field full">
                    <label for="komoditas_id">Komoditas *</label>
                    <select id="komoditas_id" name="komoditas_id" required><option value="">Memuat komoditas...</option></select>
                </div>
                <div class="pesanan-field">
                    <label for="jumlah_pesan">Jumlah Pesanan (kg) *</label>
                    <input id="jumlah_pesan" name="jumlah_pesan" type="number" min="0.01" step="0.01" placeholder="Contoh: 100" required>
                </div>
                <div class="pesanan-field">
                    <label for="tanggal_pesan">Tanggal Pesan *</label>
                    <input id="tanggal_pesan" name="tanggal_pesan" type="date" value="{{ now()->format('Y-m-d') }}" required>
                </div>
            </div>
            <div class="pesanan-actions">
                <button type="reset" class="pesanan-btn secondary">Reset</button>
                <button type="submit" id="btn-simpan-pesanan" class="pesanan-btn primary">Simpan Pesanan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const form = document.getElementById('form-pesanan');
    const alertBox = document.getElementById('pesanan-alert');
    const button = document.getElementById('btn-simpan-pesanan');

    function notice(type, message) {
        alertBox.className = 'pesanan-alert show ' + type;
        alertBox.textContent = message;
    }

    function fillSelect(id, rows, label) {
        const select = document.getElementById(id);
        select.innerHTML = `<option value="">-- Pilih ${label} --</option>`;
        (rows || []).forEach(row => {
            const option = document.createElement('option');
            option.value = row.id;
            option.textContent = row.nama;
            select.appendChild(option);
        });
        if (!rows || rows.length === 0) {
            select.innerHTML = `<option value="">Data ${label.toLowerCase()} belum tersedia</option>`;
        }
    }

    try {
        const response = await axios.get('/api/master');
        const master = response.data.data || {};
        fillSelect('pengecer_id', master.pengecer, 'Pengecer');
        fillSelect('petani_id', master.petani, 'Petani');
        fillSelect('komoditas_id', master.komoditas, 'Komoditas');
    } catch (error) {
        notice('error', error.response?.data?.message || 'Data master gagal dimuat. Periksa koneksi database dan API.');
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();
        button.disabled = true;
        button.textContent = 'Menyimpan...';
        try {
            const payload = Object.fromEntries(new FormData(form).entries());
            const response = await axios.post('/api/pesanan', payload);
            notice('success', `${response.data.message} Kode pesanan: ${response.data.data?.kode || '-'}`);
            form.reset();
            document.getElementById('tanggal_pesan').value = new Date(Date.now() - new Date().getTimezoneOffset()*60000).toISOString().slice(0,10);
        } catch (error) {
            const body = error.response?.data || {};
            const details = body.errors ? Object.values(body.errors).flat().join(' ') : '';
            notice('error', [body.message || 'Pesanan gagal disimpan.', details].filter(Boolean).join(' '));
        } finally {
            button.disabled = false;
            button.textContent = 'Simpan Pesanan';
        }
    });
});
</script>
@endpush
