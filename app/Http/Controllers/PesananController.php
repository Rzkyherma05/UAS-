<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function create()
    {
        return view('pesanan.tambah', ['user' => Auth::user()]);
    }

    private function halaman(string $halaman, string $judul, string $deskripsi)
    {
        return view('pesanan.daftar', [
            'user' => Auth::user(),
            'halaman' => $halaman,
            'judul' => $judul,
            'deskripsi' => $deskripsi,
        ]);
    }

    public function index()
    {
        return $this->halaman('daftar', 'Daftar Pesanan', 'Seluruh pesanan distribusi hasil panen yang tercatat di sistem.');
    }

    public function berjalan()
    {
        return $this->halaman('berjalan', 'Pesanan Berjalan', 'Pesanan baru atau sebagian yang masih menunggu pemenuhan.');
    }

    public function selesai()
    {
        return $this->halaman('selesai', 'Pesanan Selesai', 'Daftar pesanan yang sudah terpenuhi seluruhnya.');
    }

    public function dibatalkan()
    {
        return $this->halaman('dibatalkan', 'Pesanan Dibatalkan', 'Daftar pesanan yang berstatus batal.');
    }

    public function cari()
    {
        return $this->halaman('cari', 'Cari Pesanan', 'Temukan pesanan berdasarkan kode, pengecer, petani, atau komoditas.');
    }
}
