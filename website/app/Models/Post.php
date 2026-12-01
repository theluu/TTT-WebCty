<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Post extends Model
{
    use HasTranslations, Publishable, HasSeo, \App\Models\Concerns\SanitizesHtml, \App\Models\Concerns\FlushesContentCache;

    /** @var array<int, string> */
    protected array $sanitize = ['body'];

    protected $fillable = ['slug', 'title', 'excerpt', 'body', 'category_id', 'cover_id', 'author_name', 'reading_minutes', 'is_featured', 'status', 'published_at', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['title', 'excerpt', 'body'];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cover(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_id');
    }

    public function markets(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Market::class, 'post_market');
    }
}
