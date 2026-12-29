<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function create()
    {
        return view('pesanan.tambah', ['user' => Auth::user()]);
    }
}
