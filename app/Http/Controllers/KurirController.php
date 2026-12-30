<?php

namespace App\Http\Controllers;

class KurirController extends Controller
{
    public function index()
    {
        return view('kurir.index');
    }

    public function create()
    {
        return view('kurir.tambah');
    }
}
