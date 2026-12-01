<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Support\Locales;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class MenuService
{
    /** Menu keys rendered as footer columns, in order. */
    public const FOOTER = ['footer_services', 'footer_company'];

    /** @return array{header: array<int, array<string, mixed>>, footer: array<int, array<string, mixed>>} */
    public function forCurrentRequest(?string $currentRoute): array
    {
        // Cached as plain arrays: Laravel 13 refuses to unserialize objects from the cache by default.
        $menus = collect(Cache::rememberForever('menus.all', fn () => Menu::with(['items' => fn ($q) => $q->where('is_active', true)->whereNull('parent_id')])
            ->get()
            ->mapWithKeys(fn (Menu $m) => [$m->key => [
                'name' => $m->name,
                'items' => $m->items->map(fn (MenuItem $i) => [
                    'label' => $i->getTranslations('label'),
                    'route_name' => $i->route_name,
                    'url' => $i->url,
                    'new_tab' => $i->open_in_new_tab,
                ])->all(),
            ]])
            ->all()));

        $header = $this->items($menus->get('header'), $currentRoute);
        $footer = collect(self::FOOTER)
            ->map(fn ($key) => $menus->get($key))
            ->filter()
            ->map(fn (array $m) => ['label' => __($m['name']), 'items' => $this->items($m, $currentRoute)])
            ->values()
            ->all();

        return ['header' => $header, 'footer' => $footer];
    }

    public static function flush(): void
    {
        Cache::forget('menus.all');
    }

    /** @return array<int, array<string, mixed>> */
    private function items(?array $menu, ?string $currentRoute): array
    {
        if (! $menu) {
            return [];
        }
        $locale = app()->getLocale();

        return array_map(fn (array $i) => [
            'label' => $i['label'][$locale] ?? $i['label'][Locales::default()] ?? '',
            'href' => $this->href($i),
            'external' => $i['route_name'] === null,
            'new_tab' => $i['new_tab'],
            'active' => $i['route_name'] !== null && $this->isActive($i['route_name'], $currentRoute),
        ], $menu['items']);
    }

    private function href(array $i): string
    {
        if ($i['route_name']) {
            [$name, $hash] = array_pad(explode('#', $i['route_name'], 2), 2, null);
            if (Route::has($name)) {
                return route($name).($hash ? '#'.$hash : '');
            }
        }

        return $i['url'] ?: '#';
    }

    private function isActive(string $itemRoute, ?string $current): bool
    {
        if (! $current) {
            return false;
        }
        $group = fn (string $r) => match ($g = explode('.', explode('#', $r)[0])[0]) {
            'products' => 'services',
            default => $g,
        };

        return $group($itemRoute) === $group($current);
    }
}
