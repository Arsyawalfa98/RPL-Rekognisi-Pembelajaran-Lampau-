<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = sprintf(
            'login.%s.%s',
            $request->ip(),
            $request->input('username')
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            return redirect()->back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => __('auth.throttle', [
                        'seconds' => $seconds,
                        'minutes' => ceil($seconds / 60)
                    ])
                ]);
        }

        $response = $next($request);

        if ($response->getStatusCode() === 422 || 
            session()->has('errors')) {
            RateLimiter::hit($key, 30 * 60);
        }

        return $response;
    }
}