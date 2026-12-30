<?php

namespace App\Http\Controllers;

class KendaraanController extends Controller
{
    public function index()
    {
        return view('kendaraan.index', ['tersedia' => false]);
    }

    public function tersedia()
    {
        return view('kendaraan.index', ['tersedia' => true]);
    }

    public function create()
    {
        return view('kendaraan.tambah');
    }
}
