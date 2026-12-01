<?php

namespace App\Models;

use App\Models\Concerns\Activatable;
use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Market extends Model
{
    use HasTranslations, Activatable, Ordered, \App\Models\Concerns\FlushesContentCache;

    protected $fillable = ['slug', 'name', 'sort_order', 'is_active', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['name'];

    public function posts(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_market');
    }
}
