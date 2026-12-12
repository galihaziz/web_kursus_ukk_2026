<?php

namespace App\Http\Middleware;

// Import class request, response, dan closure Laravel
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // Cek autentikasi dan kecocokan role user sebelum lanjut ke route
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Ambil user yang sedang login
        $user = $request->user();

        // Arahkan ke halaman masuk jika belum login
        if ($user === null) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Silakan login terlebih dahulu.'], 401);
            }

            return redirect()->route('login');
        }

        // Tolak akses jika role user tidak termasuk daftar role yang diizinkan
        if ($roles !== [] && ! in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak untuk role Anda.');
        }

        // Lanjutkan request ke controller
        return $next($request);
    }
}
