<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthApiController extends Controller
{
    /**
     * POST /api/login
     * Autentikasi langsung ke tabel database `users` menggunakan Auth::attempt()
     * dan validasi kolom `role` (petugas | pimpinan).
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'role'     => 'required|in:petugas,pimpinan',
            'email'    => 'required|email|max:120',
            'password' => 'required|string|max:100',
        ], [
            'role.required'     => 'Silakan pilih peran terlebih dahulu.',
            'role.in'           => 'Peran harus petugas atau pimpinan.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $role     = (string) $request->input('role');
        $email    = trim((string) $request->input('email'));
        $password = (string) $request->input('password');

        if (!Auth::attempt(['email' => $email, 'password' => $password, 'role' => $role])) {
            return response()->json([
                'success' => false,
                'message' => "Email, kata sandi, atau peran {$role} tidak cocok.",
            ], 401);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return response()->json([
            'success'    => true,
            'message'    => 'Login berhasil. Mengalihkan ke beranda...',
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
            'redirect'   => route('beranda', [], false),
            'csrf_token' => csrf_token(),
        ], 200);
    }

    /**
     * GET /api/me
     * Mengambil profil user yang sedang login dari database.
     */
    public function me(): JsonResponse
    {
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'user'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
        ], 200);
    }

    /**
     * POST /api/logout
     * Keluar dari sesi Laravel.
     */
    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success'  => true,
            'message'  => 'Anda telah keluar dari SiPanen.',
            'redirect' => route('login', [], false),
        ], 200);
    }
}
