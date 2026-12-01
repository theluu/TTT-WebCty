<?php

namespace App\Models;

use App\Models\Concerns\Activatable;
use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Technology extends Model
{
    use HasTranslations, Activatable, Ordered;

    protected $fillable = ['slug', 'name', 'description', 'tags', 'icon', 'color', 'sort_order', 'is_active', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['name', 'description', 'tags'];
}
