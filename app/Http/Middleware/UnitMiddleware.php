<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UnitMiddleware
{
    public function handle(Request $request, Closure $next, ...$units): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Admin bebas masuk
        if (Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Ambil unit dari URL (contoh: sembako)
        $currentUnit = $request->route('unit');

        // Cek apakah petugas ini ditugaskan di unit tersebut
        if (Auth::user()->unit !== $currentUnit) {
            abort(403, 'Anda tidak memiliki akses ke unit ini.');
        }

        return $next($request);
    }
}