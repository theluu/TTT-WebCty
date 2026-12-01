<?php

namespace App\Providers;

use App\Support\Locales;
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
        // Locale-prefixed routes resolve outside HTTP requests (queues, sitemap, tests) with the default locale.
        URL::defaults(['locale' => Locales::default()]);
    }
}
