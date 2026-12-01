<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasTranslations, Publishable, HasSeo, \App\Models\Concerns\FlushesContentCache;

    protected $fillable = ['key', 'title', 'status', 'published_at', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['title'];

    public function sections(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }
}
