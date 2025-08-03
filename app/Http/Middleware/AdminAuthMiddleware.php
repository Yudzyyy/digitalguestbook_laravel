<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah session 'is_admin_logged_in' ada dan bernilai true
        if ($request->session()->get('is_admin_logged_in') !== true) {
            // Jika tidak, paksa pengguna kembali ke halaman login
            return redirect()->route('login');
        }

        // Jika sudah login, izinkan untuk melanjutkan ke halaman tujuan
        return $next($request);
    }
}
