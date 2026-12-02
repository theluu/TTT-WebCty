<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\CvDownloadController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareersController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Forms\ContactLeadController;
use App\Http\Controllers\Forms\JobApplicationController;
use App\Http\Controllers\Forms\SubscribeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleRedirectController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use App\Support\Locales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/'.Locales::default(), 301));

/** 301 from an old /blog URL to its /news equivalent, keeping the query string. */
$newsRedirect = fn (Request $request, string $locale, ?string $slug = null) => redirect(
    '/'.$locale.'/news'.($slug !== null ? '/'.$slug : '').($request->getQueryString() ? '?'.$request->getQueryString() : ''),
    301
);
Route::get('/blog/{slug?}', fn (Request $request, ?string $slug = null) => $newsRedirect($request, Locales::default(), $slug));
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

// Admin-only file download (outside Filament so it can stream; same auth guard).
Route::get('/admin/job-applications/{application}/cv', CvDownloadController::class)
    ->middleware(['auth'])
    ->name('admin.cv');

Route::prefix('{locale}')
    ->where(['locale' => implode('|', Locales::supported())])
    ->middleware(SetLocale::class)
    ->group(function () use ($newsRedirect) {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/services', [ServicesController::class, 'index'])->name('services.index');
        Route::get('/services/{slug}', [ServicesController::class, 'show'])->name('services.show');
        Route::get('/products/{slug}', [ProductsController::class, 'show'])->name('products.show');
        Route::get('/about-us', AboutController::class)->name('about');
        Route::get('/careers', [CareersController::class, 'index'])->name('careers.index');
        Route::get('/careers/{slug}', [CareersController::class, 'show'])->name('careers.show');
        Route::get('/news', [BlogController::class, 'index'])->name('blog.index');
        Route::get('/news/{slug}', [BlogController::class, 'show'])->name('blog.show');
        // The listing used to live at /blog (renamed to /news for SEO, Dec 2026).
        Route::get('/blog/{slug?}', fn (Request $request, ?string $slug = null) => $newsRedirect($request, app()->getLocale(), $slug));
        Route::get('/contact', [ContactController::class, 'show'])->name('contact');
        Route::get('/privacy-policy', PrivacyController::class)->name('privacy');

        Route::middleware('throttle:forms')->group(function () {
            Route::post('/forms/contact', ContactLeadController::class)->name('forms.contact');
            Route::post('/forms/apply', JobApplicationController::class)->name('forms.apply');
            Route::post('/forms/subscribe', SubscribeController::class)->name('forms.subscribe');
        });
    });

// Any other unprefixed GET URL: 301 to the default-locale version when that route exists.
Route::fallback(LocaleRedirectController::class);
