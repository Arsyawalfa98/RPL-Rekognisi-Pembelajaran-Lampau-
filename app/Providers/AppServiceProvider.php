<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrap();
         
        // Pastikan folder sudah dibuat
        $paths = [
            storage_path('app/private/berkas/cv'),
            storage_path('app/private/berkas/f02'),
            storage_path('app/private/berkas/f03'),
            storage_path('app/private/files'), // Tambahkan ini
        ];

        foreach ($paths as $path) {
            if (!file_exists($path)) {
                if (!mkdir($path, 0755, true)) {
                    Log::warning("Failed to create directory: {$path}");
                } else {
                    Log::info("Created directory: {$path}");
                }
            }
        }

        if(config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}