<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class SeoMetadata extends Model
{
    use HasTranslations, \App\Models\Concerns\FlushesContentCache;

    protected $table = 'seo_metadata';

    protected $fillable = ['title', 'description', 'og_image_id', 'canonical_url', 'noindex'];

    /** @var array<int, string> */
    public array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return [
            'noindex' => 'boolean',
        ];
    }

    public function ogImage(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }

    public function seoable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo();
    }
}
