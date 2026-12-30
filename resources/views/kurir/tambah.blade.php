@extends('layouts.app')

@section('judul', 'Tambah Kurir')

@section('isi')
    <div class="form-page">
        <h1>Tambah Kurir</h1>
        <p>Catat kurir dan pilih kendaraan yang digunakan.</p>

        <div id="form-kurir" class="form-card">
            <form>
                <div class="galat-form form-error d-none"></div>
                <div class="isi-form"></div>
                <button class="form-submit" type="submit">Simpan kurir</button>
                <a class="form-cancel" href="{{ route('kurir.index') }}">Kembali</a>
            </form>
        </div>
    </div>
@endsection

@push('styles')
<style>
.form-page{width:min(100%,640px);text-align:left}
.form-page h1{font-size:clamp(28px,4vw,40px);margin:0 0 5px}
.form-page>p{margin-bottom:20px}
.form-card{padding:24px;border:1px solid #35402426;border-radius:14px;background:#F6EFE2}
.form-card .mb-3{margin-bottom:16px}
.form-card .form-label{display:block;margin-bottom:6px;font-size:14px;font-weight:600}
.form-card .form-control,.form-card .form-select{width:100%;padding:10px 12px;border:1px solid #C6B799;border-radius:8px;background:#FFFDF8;color:#354024;font:inherit}
.form-card .form-control:focus,.form-card .form-select:focus{outline:2px solid #35402455}
.form-card .form-error{margin-bottom:14px;padding:12px;border:1px solid #dfaaa0;border-radius:8px;background:#f8dfd9;color:#8c2414}
.form-card .d-none{display:none}
.form-card .form-submit,.form-card .form-cancel{display:inline-block;padding:10px 14px;border:1px solid #354024;border-radius:8px;font:inherit;text-decoration:none;cursor:pointer}
.form-card .form-submit{background:#354024;color:#FFF9ED}
.form-card .form-submit:disabled{opacity:.6;cursor:not-allowed}
.form-card .form-cancel{margin-left:7px;background:transparent;color:#354024}
</style>
@endpush

@push('scripts')
<script>
SiPanen.formHalaman({
    kunci: 'kurir',
    endpoint: 'kurir',
    redirect: @json(route('kurir.index', [], false)),
    fields: [
        { name: 'nama', label: 'Nama kurir', required: true },
        { name: 'no_hp', label: 'No. HP', type: 'tel', required: true },
        {
            name: 'kendaraan_id',
            label: 'Kendaraan',
            type: 'select',
            required: true,
            sumber: {
                url: 'kendaraan/pilihan',
                label: '{plat_nomor} - {jenis}',
            },
        },
    ],
}).catch((error) => SiPanen.notif(SiPanen.galat(error), 'danger'));
</script>
@endpush
