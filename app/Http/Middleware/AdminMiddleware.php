<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user belum login
        if (!Auth::check()) {
            return redirect('/');
        }

        // Cek role admin
        if (Auth::user()->role != 'admin') {
            abort(403, 'Akses Ditolak');
        }

        return $next($request);
    }
}
