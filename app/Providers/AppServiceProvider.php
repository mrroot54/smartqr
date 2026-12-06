<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS for ngrok + production
        if (!app()->environment('local')) {
            URL::forceScheme('https');
        }

        // ✅ FORCE FIX: QR Code ko GD use karne ko majboor karo
        // Isse "imagick extension" ka error nahi aayega aur GD library use hogi.
        config(['qrcode.driver' => 'gd']);

        // Load Migrations from Custom Sub-Folders (Category Wise)
        foreach (glob(database_path('migrations/*'), GLOB_ONLYDIR) as $directory) {
            $this->loadMigrationsFrom($directory);
        }
    }
}