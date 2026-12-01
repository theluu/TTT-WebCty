<?php

namespace App\Providers;

use App\Support\Locales;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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

        // Public forms: 5 submissions per minute per IP.
        RateLimiter::for('forms', fn (Request $request) => Limit::perMinute(5)->by($request->ip())
            ->response(function (Request $request, array $headers) {
                $message = __('Too many requests. Please wait a minute and try again.');

                // Inertia forms show the message inline instead of an error page.
                return $request->header('X-Inertia')
                    ? back()->withErrors(['form' => $message])
                    : response($message, 429, $headers);
            }));
    }
}
