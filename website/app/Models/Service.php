<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Ordered;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use HasTranslations, Publishable, Ordered, HasSeo;

    protected $fillable = ['slug', 'title', 'tagline', 'excerpt', 'body', 'highlights', 'icon', 'color', 'image_id', 'is_featured', 'sort_order', 'status', 'published_at', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['title', 'tagline', 'excerpt', 'body', 'highlights'];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function image(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }
}
