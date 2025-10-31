<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserActive
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->is_active != 1) {
            // Auth::logout(); //dipaksa logout
            return redirect()->route('home')->with('error', 'Akun Anda belum aktif. belum dapat melakukan pemilihan prodi RPL.');
        }

        return $next($request);
    }
}