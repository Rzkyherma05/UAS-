@extends('layouts.app')

@section('judul', 'Tambah Kendaraan')

@section('isi')
    <div class="page-frame">
        <nav class="tabs">
            <a class="tab" href="{{ route('kendaraan.index') }}">Daftar Kendaraan</a>
            <a class="tab active" href="{{ route('kendaraan.tambah') }}">Tambah Kendaraan</a>
            <a class="tab" href="{{ route('kurir.index') }}">Data Kurir</a>
            <a class="tab" href="{{ route('jadwal.index') }}">Jadwal Pengiriman</a>
            <a class="tab" href="{{ route('kendaraan.tersedia') }}">Ketersediaan Armada</a>
            <a class="tab" href="{{ route('riwayat.index') }}">Riwayat Pemakaian</a>
        </nav>

        <span class="label">&#9679; ARMADA &amp; LOGISTIK</span>
        <header class="page-heading">
            <h1>Tambah Kendaraan</h1>
            <p>Daftarkan kendaraan untuk armada pengiriman.</p>
        </header>

        <div id="form-kendaraan" class="form-card">
            <form>
                <div class="galat-form form-error d-none"></div>
                <div class="isi-form"></div>
                <button class="form-submit" type="submit">Simpan kendaraan</button>
                <a class="form-cancel" href="{{ route('kendaraan.index') }}">Kembali</a>
            </form>
        </div>
    </div>
@endsection

@push('styles')
<style>
.page-frame{width:100%;text-align:left}
.tabs{display:flex!important;flex-direction:row!important;gap:8px;flex-wrap:wrap;margin-bottom:26px}
.tabs .tab{display:inline-flex!important;width:auto!important;flex:0 0 auto!important;padding:10px 20px;border-radius:10px;border:1px solid #35402440;background:#FFF9ED;color:#354024;text-decoration:none;font-size:14px;font-weight:600}
.tabs .tab.active{background:#A34E14;color:#FFF9ED;border-color:#A34E14}
.label{display:inline-block;background:#354024;color:#FFF9ED;padding:6px 14px;border-radius:999px;font-size:11px;letter-spacing:1px;font-weight:600;margin-bottom:14px}
.page-heading{margin-bottom:18px}
.page-heading h1{font-size:clamp(30px,4vw,44px);margin:0 0 5px;color:#354024}
.page-heading p{color:#4C3D19;margin:0}
.form-card{padding:28px;border:1px solid #35402426;border-radius:14px;background:rgba(246,239,226,.96)}
.form-card .mb-3{margin-bottom:16px}
.form-card .form-label{display:block;margin-bottom:6px;font-size:14px;font-weight:600}
.form-card .form-control,.form-card .form-select{width:100%;padding:11px 12px;border:1px solid #C6B799;border-radius:8px;background:#FFFDF8;color:#354024;font:inherit}
.form-card .form-control:focus,.form-card .form-select:focus{outline:2px solid #35402455}
.form-card .form-error{margin-bottom:14px;padding:12px;border:1px solid #dfaaa0;border-radius:8px;background:#f8dfd9;color:#8c2414}
.form-card .d-none{display:none}
.form-card .form-submit,.form-card .form-cancel{display:inline-block;width:auto;padding:11px 18px;border:1px solid #354024;border-radius:8px;font:inherit;text-decoration:none;cursor:pointer}
.form-card .form-submit{background:#354024;color:#FFF9ED}
.form-card .form-submit:disabled{opacity:.6;cursor:not-allowed}
.form-card .form-cancel{margin-left:7px;background:transparent;color:#354024}
</style>
@endpush

@push('scripts')
<script>
SiPanen.formHalaman({
    kunci: 'kendaraan',
    endpoint: 'kendaraan',
    redirect: @json(route('kendaraan.index', [], false)),
    fields: [
        { name: 'plat_nomor', label: 'Plat nomor', required: true },
        { name: 'jenis', label: 'Jenis kendaraan', required: true },
        { name: 'kapasitas_kg', label: 'Kapasitas (kg)', type: 'number', required: true, step: '1' },
    ],
}).catch((error) => SiPanen.notif(SiPanen.galat(error), 'danger'));
</script>
@endpush
