<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /** POST /api/login */
    public function login(Request $r)
    {
        $kredensial = $r->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($kredensial)) {
            return response()->json(['message' => 'Email atau password salah.'], 422);
        }

        $r->session()->regenerate();

        return response()->json([
            'message'  => 'Login berhasil.',
            'user'     => ['name' => Auth::user()->name, 'role' => Auth::user()->role],
            'redirect' => '/beranda',
        ]);
    }

    /** POST /api/logout */
    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return response()->json(['message' => 'Anda telah keluar.']);
    }
}
