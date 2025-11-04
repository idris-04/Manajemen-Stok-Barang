<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user(); // Ambil user yang sedang login

        // Jika belum login -> redirect ke login
        if (!$user) {
            return redirect()->route('login');
        }

        // Jika user adalah admin -> bebas akses ke semua route
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Ambil role yang diminta dari route middleware
        $requiredRole = $roles[0] ?? null;

        // Cek apakah role user sesuai dengan role route
        if ($requiredRole !== $user->role) {
            abort(403, 'ANDA TIDAK MEMILIKI AKSES KE HALAMAN INI.');
        }

        return $next($request);
    }
}
