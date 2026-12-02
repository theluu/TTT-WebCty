<?php

namespace App\Http\Middleware;

use App\Models\Office;
use App\Models\Page;
use App\Models\Product;
use App\Support\ContentCache;
use App\Support\Present;
use App\Models\Setting;
use App\Services\MenuService;
use App\Support\Locales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /** Settings that may be exposed to the browser. */
    public const PUBLIC_SETTINGS = ['email', 'phone', 'hotline', 'linkedin_url', 'facebook_url', 'youtube_url', 'business_hours', 'booking_url', 'legal_name', 'address'];

    /** Named routes the frontend links to (resolved in the current locale). */
    public const LINKABLE_ROUTES = [
        'home', 'services.index', 'about', 'careers.index', 'blog.index', 'contact', 'privacy',
        'forms.contact', 'forms.apply', 'forms.subscribe',
    ];

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /** @return array<string, mixed> */
    public function share(Request $request): array
    {
        // Closures: evaluated at render time, after SetLocale has run.
        $routeName = $request->route()?->getName();

        return [
            ...parent::share($request),
            'locale' => fn () => app()->getLocale(),
            'locales' => fn () => Locales::options(),
            'alternates' => fn () => $this->alternates($request),
            'routes' => fn () => $this->routes(),
            'currentRoute' => $routeName,
            'menus' => fn () => app(MenuService::class)->forCurrentRequest($routeName),
            'settings' => fn () => array_intersect_key(Setting::allCached(), array_flip(self::PUBLIC_SETTINGS)),
            'translations' => fn () => $this->translations(app()->getLocale()),
            'footer' => fn () => ContentCache::remember('footer.'.app()->getLocale(), fn () => [
                'offices' => Office::visible()->ordered()->get()->map(fn ($o) => Present::office($o))->all(),
                'products' => Product::visible()->ordered()->get()->map(fn ($p) => ['title' => Present::localize($p)->title, 'url' => route('products.show', ['slug' => $p->slug])])->all(),
            ]),
            'flash' => fn () => ['status' => $request->session()->get('status')],
        ];
    }

    /** @return array<string, string> locale => URL of the current page in that locale */
    private function alternates(Request $request): array
    {
        $route = $request->route();
        if (! $route?->getName() || ! str_starts_with($route->uri(), '{locale}')) {
            return collect(Locales::enabled())->mapWithKeys(fn ($l) => [$l => url('/'.$l)])->all();
        }

        return collect(Locales::enabled())
            ->mapWithKeys(fn ($l) => [$l => route($route->getName(), [...$route->parameters(), 'locale' => $l])])
            ->all();
    }

    /** @return array<string, string> */
    private function routes(): array
    {
        $routes = collect(self::LINKABLE_ROUTES)
            ->filter(fn ($name) => Route::has($name))
            ->mapWithKeys(fn ($name) => [$name => route($name)])
            ->all();

        $routes['privacy_published'] = (bool) Page::query()->where('key', 'privacy')->visible()->exists();

        return $routes;
    }

    /** @return array<string, string> */
    private function translations(string $locale): array
    {
        $path = lang_path("$locale.json");
        if (! File::exists($path)) {
            return [];
        }

        // Keyed by file mtime so a deploy with edited language files takes effect immediately.
        return Cache::rememberForever("translations.$locale.".File::lastModified($path), fn () => File::json($path));
    }
}
