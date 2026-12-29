<?php

namespace App\Http\Controllers;

class PesananController extends Controller
{
    public function create()
    {
        return view('pesanan.tambah', ['user' => session('sipanen_user')]);
    }
}
