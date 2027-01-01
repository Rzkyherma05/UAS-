@extends('layouts.app')

@section('judul', 'Tambah Jadwal Pengiriman')

@section('isi')
    <div class="page-frame">
        <header class="page-heading">
            <div>
                <h1>Tambah Jadwal</h1>
                <p>Pilih pesanan, kendaraan yang tersedia, kurir, dan tanggal pengiriman.</p>
            </div>
            <a class="btn-kembali" href="{{ route('jadwal.index') }}">Kembali</a>
        </header>

        <form class="form-jadwal" method="POST" action="{{ route('jadwal.simpan') }}">
            @csrf

            <label>
                Pesanan
                <select name="pesanan_id" required>
                    <option value="">Pilih pesanan</option>
                    @foreach ($pesanan as $p)
                        <option value="{{ $p->id }}" @selected(old('pesanan_id') == $p->id)>
                            {{ $p->kode }} ({{ $p->status }})
                        </option>
                    @endforeach
                </select>
                @error('pesanan_id') <small>{{ $message }}</small> @enderror
            </label>

            <label>
                Kendaraan tersedia
                <select name="kendaraan_id" required>
                    <option value="">Pilih kendaraan</option>
                    @foreach ($kendaraan as $k)
                        <option value="{{ $k->id }}" @selected(old('kendaraan_id') == $k->id)>
                            {{ $k->jenis }} - {{ $k->plat_nomor }}
                        </option>
                    @endforeach
                </select>
                @error('kendaraan_id') <small>{{ $message }}</small> @enderror
            </label>

            <label>
                Kurir
                <select name="kurir_id" required>
                    <option value="">Pilih kurir</option>
                    @foreach ($kurir as $k)
                        <option value="{{ $k->id }}" @selected(old('kurir_id') == $k->id)>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kurir_id') <small>{{ $message }}</small> @enderror
            </label>

            <label>
                Tanggal pengiriman
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                @error('tanggal') <small>{{ $message }}</small> @enderror
            </label>

            <button type="submit">Simpan Jadwal</button>
        </form>
    </div>
@endsection

@push('styles')
<style>
.page-frame{width:min(100%,680px);text-align:left}
.page-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:22px}
.page-heading h1{font-size:clamp(28px,4vw,40px);margin:0 0 5px}
.page-heading p{color:#4C3D19;margin:0}
.btn-kembali{border:1px solid #354024;border-radius:10px;padding:9px 16px;color:#354024;text-decoration:none;font-size:14px;background:#FFF9ED;white-space:nowrap}
.form-jadwal{display:grid;gap:16px;border:1px solid #35402426;border-radius:14px;background:#FFF9ED;padding:20px}
.form-jadwal label{display:grid;gap:7px;font-size:14px;color:#354024;font-weight:600}
.form-jadwal select,.form-jadwal input{padding:11px 13px;border:1px solid #35402440;border-radius:9px;background:#fff;font-size:14px;color:#4C3D19}
.form-jadwal small{color:#b3261e;font-weight:400}
.form-jadwal button{border:0;border-radius:10px;padding:12px 18px;background:#354024;color:#FFF9ED;font-size:15px;cursor:pointer}
.form-jadwal button:hover{opacity:.9}
</style>
@endpush
