<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // ✅ Pastikan Anda mengimpor facade Auth

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ✅ Tambahkan logika pengecekan role di sini
        // Periksa apakah user sudah login
        if (Auth::check()) {
            // Periksa apakah role user adalah 'admin'
            if (Auth::user()->role === 'admin') {
                return $next($request); // Jika ya, lanjutkan permintaan
            } else {
                // Jika user login tapi bukan admin, arahkan ke halaman home atau dashboard biasa
                // Anda bisa mengubahnya ke halaman login atau halaman error lain jika diinginkan
                return redirect('/home')->with('error', 'Anda tidak memiliki izin akses admin.');
            }
        }

        // Jika user belum login, arahkan ke halaman login
        // Ini penting agar user yang belum login tidak bisa mengakses rute admin
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
    }
}