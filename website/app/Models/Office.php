<?php

namespace App\Models;

use App\Models\Concerns\Activatable;
use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Office extends Model
{
    use HasTranslations, Activatable, Ordered, \App\Models\Concerns\FlushesContentCache;

    protected $fillable = ['name', 'city', 'address', 'description', 'phone', 'email', 'map_url', 'sort_order', 'is_active', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['name', 'address', 'description'];
}
