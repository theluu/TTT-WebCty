<?php

namespace App\Support;

use App\Models\Language;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Locales
{
    private const CACHE_KEY = 'locales.enabled';

    public static function default(): string
    {
        return config('locales.default');
    }

    /** @return array<int, string> */
    public static function supported(): array
    {
        return array_keys(config('locales.supported'));
    }

    public static function isSupported(?string $code): bool
    {
        return in_array($code, self::supported(), true);
    }

    /**
     * Enabled locale codes in display order. The default locale is always enabled.
     *
     * @return array<int, string>
     */
    public static function enabled(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $rows = Schema::hasTable('languages')
                ? Language::query()->orderBy('sort_order')->get()
                : collect();

            // A supported locale without a row counts as enabled; the default can never be disabled.
            $order = $rows->pluck('sort_order', 'code');
            $disabled = $rows->where('is_enabled', false)->pluck('code')->all();

            return collect(self::supported())
                ->reject(fn ($c) => $c !== self::default() && in_array($c, $disabled, true))
                ->sortBy(fn ($c, $i) => [$c === self::default() ? 0 : 1, $order[$c] ?? 100 + $i])
                ->values()
                ->all();
        });
    }

    public static function isEnabled(?string $code): bool
    {
        return in_array($code, self::enabled(), true);
    }

    /**
     * Display data for the language switcher.
     *
     * @return array<int, array{code: string, native: string, hreflang: string}>
     */
    public static function options(): array
    {
        $labels = Schema::hasTable('languages')
            ? Language::query()->pluck('native_name', 'code')->all()
            : [];

        return array_map(fn (string $code) => [
            'code' => $code,
            'native' => $labels[$code] ?? config("locales.supported.$code.native"),
            'hreflang' => config("locales.supported.$code.hreflang"),
        ], self::enabled());
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
