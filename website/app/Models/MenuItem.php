<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MenuItem extends Model
{
    use HasTranslations, \App\Models\Concerns\FlushesContentCache;

    protected static function booted(): void
    {
        static::saved(fn () => \App\Services\MenuService::flush());
        static::deleted(fn () => \App\Services\MenuService::flush());
    }

    protected $fillable = ['menu_id', 'parent_id', 'label', 'route_name', 'url', 'open_in_new_tab', 'sort_order', 'is_active'];

    /** @var array<int, string> */
    public array $translatable = ['label'];

    protected function casts(): array
    {
        return [
            'open_in_new_tab' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function menu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order');
    }
}
