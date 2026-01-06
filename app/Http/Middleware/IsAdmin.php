<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // cek apakah role nya admin?
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak, hanya untuk admin'], 403);
        }
        // kalau lolos, silahkan lanjut
        return $next($request);
    }
}
