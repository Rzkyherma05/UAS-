<?php

namespace App\Http\Controllers;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('sipanen_user')) {
            return redirect()->route('beranda');
        }

        return view('login');
    }

    public function beranda()
    {
        return view('beranda', ['user' => session('sipanen_user')]);
    }
}
