<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class PetugasMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek login
        if (!Auth::check()) {
            return redirect('/');
        }

        // Cek role petugas
        if (Auth::user()->role != 'petugas') {
            abort(403, 'Akses Ditolak');
        }

        return $next($request);
    }
}
