<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Ordered;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class JobPosting extends Model
{
    use HasTranslations, Publishable, Ordered, HasSeo, \App\Models\Concerns\SanitizesHtml, \App\Models\Concerns\FlushesContentCache;

    /** @var array<int, string> */
    protected array $sanitize = ['description'];

    protected $table = 'jobs';

    protected $fillable = ['slug', 'title', 'summary', 'description', 'department', 'location', 'employment_type', 'work_mode', 'closes_at', 'is_featured', 'sort_order', 'status', 'published_at', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['title', 'summary', 'description'];

    protected function casts(): array
    {
        return [
            'closes_at' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    /** Published and not past its closing date. */
    public function scopeVisible(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('status', \App\Enums\ContentStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(fn ($q) => $q->whereNull('closes_at')->orWhereDate('closes_at', '>=', now()->toDateString()));
    }

    public function isVisible(): bool
    {
        return $this->status === \App\Enums\ContentStatus::Published
            && $this->published_at?->lte(now())
            && ($this->closes_at === null || $this->closes_at->endOfDay()->gte(now()));
    }

    public function applications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }
}
