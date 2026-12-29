<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthApiController extends Controller
{
    /**
     * POST /api/login
     * Validasi peran (petugas / pemimpin), username, dan kata sandi.
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'peran'    => 'required|in:petugas,pemimpin',
            'username' => 'required|string|max:60',
            'password' => 'required|string|max:100',
        ], [
            'peran.required'    => 'Silakan pilih peran terlebih dahulu.',
            'peran.in'          => 'Peran harus petugas atau pemimpin.',
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Akun demo sementara — ganti bagian ini dengan query Eloquent User & Hash::check()
        // saat sudah terhubung ke tabel database MySQL sipanen.
        $akun = [
            'petugas' => [
                'user' => 'petugas',
                'pass' => 'petugas123',
                'nama' => 'Petugas Lapangan',
            ],
            'pemimpin' => [
                'user' => 'pemimpin',
                'pass' => 'pemimpin123',
                'nama' => 'Pemimpin Cabang',
            ],
        ];

        $peran    = (string) $request->input('peran');
        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');
        $target   = $akun[$peran];

        if ($username === $target['user'] && hash_equals($target['pass'], $password)) {
            $request->session()->regenerate();
            $userData = [
                'username' => $target['user'],
                'nama'     => $target['nama'],
                'peran'    => $peran,
            ];
            session(['sipanen_user' => $userData]);

            return response()->json([
                'success'    => true,
                'message'    => 'Login berhasil. Mengalihkan ke beranda...',
                'user'       => $userData,
                'redirect'   => route('beranda', [], false),
                'csrf_token' => csrf_token(),
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => "Username atau kata sandi {$peran} salah.",
        ], 401);
    }

    /**
     * GET /api/me
     * Mengambil informasi akun yang sedang login.
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'user'    => session('sipanen_user'),
        ], 200);
    }

    /**
     * POST /api/logout
     * Mengakhiri sesi dan mengembalikan URL halaman login.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->session()->forget('sipanen_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success'  => true,
            'message'  => 'Anda telah keluar dari SiPanen.',
            'redirect' => route('login', [], false),
        ], 200);
    }
}
