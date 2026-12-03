<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa apakah pengguna yang login memiliki salah satu role yang diizinkan.
     * Contoh penggunaan di route: ->middleware('role:admin') atau ->middleware('role:admin,perusahaan')
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Pastikan pengguna sudah login terlebih dahulu
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Tolak akses (403 Forbidden) jika role pengguna tidak termasuk yang diizinkan
        if (! in_array($request->user()->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
