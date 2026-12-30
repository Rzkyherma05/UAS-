@extends('layouts.app')

@section('judul', 'Buat pesanan')

@section('isi')
    <h1 class="h4 mb-1">Buat pesanan</h1>
    <p class="text-muted">Catat hasil panen yang dipesan pengecer dari petani.</p>

    <div id="form-pesanan" class="card border-0 shadow-sm" style="max-width: 640px">
        <form class="card-body p-4">
            <div class="galat-form alert alert-danger d-none"></div>
            <div class="isi-form"></div>
            <button class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Simpan pesanan</button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const pilih = (jenis, label) => ({ url: 'pesanan/pilihan/' + jenis, label });

    SiPanen.formHalaman({
        kunci: 'pesanan',
        endpoint: 'pesanan',
        fields: [
            { name: 'pengecer_id', label: 'Pengecer', type: 'select', required: true, sumber: pilih('pengecer', '{nama_toko} - {wilayah}') },
            { name: 'petani_id', label: 'Petani', type: 'select', required: true, sumber: pilih('petani', '{nama} - {desa}') },
            { name: 'komoditas_id', label: 'Komoditas', type: 'select', required: true, sumber: pilih('komoditas', 'nama') },
            { name: 'jumlah_pesan', label: 'Jumlah pesan (kg)', type: 'number', required: true, step: '0.01', min: 0.01 },
            { name: 'tanggal_pesan', label: 'Tanggal pesan', type: 'date', required: true, default: 'today' },
        ],
    }).catch((e) => SiPanen.notif(SiPanen.galat(e), 'danger'));
</script>
@endpush
