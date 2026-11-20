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
        if (!app()->runningInConsole() && (
            request()->header('X-Forwarded-Proto') === 'https' ||
            str_contains(request()->getHost(), 'onrender.com')
        )) {
            URL::forceScheme('https');
        }
    }
}