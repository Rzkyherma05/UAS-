<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthSiPanen
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $isApi = $request->expectsJson() || $request->is('api/*');

        if (!Auth::check()) {
            if ($isApi) {
                return response()->json([
                    'success'  => false,
                    'message'  => 'Sesi belum aktif. Silakan login terlebih dahulu.',
                    'redirect' => route('login', [], false),
                ], 401);
            }

            return redirect()->route('login');
        }

        $user = Auth::user();
        $role = strtolower((string) ($user->role ?? ''));

        if (!empty($roles) && !in_array($role, $roles, true)) {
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
