<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class WebAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('user') || session('user')['role'] !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }
        return $next($request);
    }
}