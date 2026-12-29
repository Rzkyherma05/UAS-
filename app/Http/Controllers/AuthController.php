<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('beranda');
        }

        return view('login');
    }

    public function beranda()
    {
        return view('beranda', ['user' => Auth::user()]);
    }
}
