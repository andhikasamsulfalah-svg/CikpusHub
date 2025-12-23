<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek jika user belum login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Cek role user
        $userRole = auth()->user()->role;
        
        // Jika role tidak sesuai
        if ($userRole !== $role) {
            // Redirect berdasarkan role yang dimiliki
            if ($userRole === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Anda sudah login sebagai admin!');
            }
            
            return redirect()->route('pengaduan.create')
                ->with('error', 'Akses ditolak! Halaman untuk ' . $role . ' saja.');
        }

        return $next($request);
    }
}