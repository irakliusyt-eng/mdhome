<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        // Anchor all generated URLs (route(), url(), notifications, etc.) to the
        // trusted APP_URL instead of the incoming request Host header, so a
        // mismatched/spoofed Host can never leak a wrong domain into links.
        URL::forceRootUrl(config('app.url'));

        if (str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
