<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login DAN rolenya ada di daftar $roles
        if (! $request->user() || ! in_array($request->user()->role, $roles)) {
            // Jika tidak, lempar ke halaman dashboard (yang akan me-redirect mereka)
            // atau tampilkan halaman "Forbidden"
            abort(403, 'Akses ditolak. Anda tidak memiliki hak.');
        }

        return $next($request);
    }
}
