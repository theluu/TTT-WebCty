<?php

namespace App\Models\Concerns;

use App\Enums\ContentStatus;
use App\Support\Locales;
use Illuminate\Database\Eloquent\Builder;

/**
 * Draft/Published workflow with per-locale publishing.
 *
 * @property ContentStatus $status
 */
trait Publishable
{
    public static function bootPublishable(): void
    {
        static::saving(function ($model) {
            if ($model->status === ContentStatus::Published && $model->published_at === null) {
                $model->published_at = now();
            }
            $locales = $model->published_locales ?? [];
            if (! in_array(Locales::default(), $locales, true)) {
                $model->published_locales = array_values(array_unique([Locales::default(), ...$locales]));
            }
        });
    }

    public function initializePublishable(): void
    {
        $this->mergeCasts([
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
            'published_locales' => 'array',
        ]);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), ContentStatus::Published)
            ->whereNotNull($this->qualifyColumn('published_at'))
            ->where($this->qualifyColumn('published_at'), '<=', now());
    }

    public function isVisible(): bool
    {
        return $this->status === ContentStatus::Published
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function isPublishedIn(string $locale): bool
    {
        if (! $this->isVisible()) {
            return false;
        }

        return $locale === Locales::default() || in_array($locale, $this->published_locales ?? [], true);
    }
}
