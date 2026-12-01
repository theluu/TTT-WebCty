<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Version-stamped cache for public content. Any content save bumps the version,
 * so every cached page/sitemap entry is invalidated at once (no tag support needed).
 */
class ContentCache
{
    public const TTL = 3600;

    public static function version(): int
    {
        return (int) Cache::get('content.version', 1);
    }

    public static function bump(): void
    {
        Cache::forever('content.version', self::version() + 1);
    }

    public static function remember(string $key, \Closure $callback): mixed
    {
        return Cache::remember("content.v".self::version().".$key", self::TTL, $callback);
    }
}
