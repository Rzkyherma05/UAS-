<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthSiPanen
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = session('sipanen_user');
        $isApi = $request->expectsJson() || $request->is('api/*');

        if (!$user) {
            if ($isApi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi belum aktif. Silakan login terlebih dahulu.',
                    'redirect' => route('login', [], false),
                ], 401);
            }

            return redirect()->route('login');
        }

        if (!empty($roles) && !in_array($user['peran'] ?? '', $roles, true)) {
            $pesan = 'Akses ditolak. Fitur ini hanya untuk peran: ' . implode(', ', array_map('ucfirst', $roles)) . '.';

            if ($isApi) {
                return response()->json([
                    'success' => false,
                    'message' => $pesan,
                ], 403);
            }

            return redirect()->route('beranda')->with('error', $pesan);
        }

        return $next($request);
    }
}
