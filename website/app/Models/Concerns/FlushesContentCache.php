<?php

namespace App\Models\Concerns;

use App\Support\ContentCache;

trait FlushesContentCache
{
    public static function bootFlushesContentCache(): void
    {
        static::saved(fn () => ContentCache::bump());
        static::deleted(fn () => ContentCache::bump());
    }
}
