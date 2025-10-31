<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleUsers
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role != 1 && Auth::user()->role != 3 && Auth::user()->role != 4 && Auth::user()->role != 5) {
            // Auth::logout(); //dipaksa logout
            return redirect()->route('home')->with('error', 'Role Anda Tidak Berhak Mengakses Halaman ini.');
        }
        return $next($request);
    }
}
