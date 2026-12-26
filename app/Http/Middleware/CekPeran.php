<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekPeran
{
    /**
     * Pemakaian di rute: ->middleware('peran:petugas')  atau  'peran:petugas,pimpinan'
     * Pemeriksaan dilakukan di backend, jadi tetap aman walau menu disembunyikan atau URL diketik manual.
     */
    public function handle(Request $request, Closure $next, string ...$peran)
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        if (! in_array($user->role, $peran, true)) {
            abort(403, 'Peran Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
