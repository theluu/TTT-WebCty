<?php

namespace App\Models;

use App\Support\Locales;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use \App\Models\Concerns\FlushesContentCache;

    protected $fillable = ['code', 'name', 'native_name', 'is_enabled', 'sort_order'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'sort_order' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Locales::flush());
        static::deleted(fn () => Locales::flush());
    }
}
