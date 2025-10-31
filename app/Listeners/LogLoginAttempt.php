<?php 

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Log;

class LogLoginAttempt
{
    public function handle($event)
    {
        if ($event instanceof Login) {
            Log::channel('auth')->info('Successful login', [
                'user' => $event->user->username,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } elseif ($event instanceof Failed) {
            Log::channel('auth')->warning('Failed login attempt', [
                'username' => $event->credentials['username'],
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        }
    }
}

// Di EventServiceProvider:
protected $listen = [
    'Illuminate\Auth\Events\Login' => [
        'App\Listeners\LogLoginAttempt',
    ],
    'Illuminate\Auth\Events\Failed' => [
        'App\Listeners\LogLoginAttempt',
    ],
];