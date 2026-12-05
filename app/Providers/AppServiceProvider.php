<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Wasmer memberi nama database lewat DB_NAME
        if (env('DB_NAME')) {
            config(['database.connections.mysql.database' => env('DB_NAME')]);
        }

        // Pakai HTTPS saat online
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}