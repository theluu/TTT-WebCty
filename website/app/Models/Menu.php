<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected static function booted(): void
    {
        static::saved(fn () => \App\Services\MenuService::flush());
        static::deleted(fn () => \App\Services\MenuService::flush());
    }

    protected $fillable = ['key', 'name'];

    public function items(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order');
    }
}
