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
            if (empty($model->published_locales)) {
                $model->published_locales = [Locales::default()];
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

    /** Approved locales; records without a list count as English-only. */
    public function publishedLocales(): array
    {
        return $this->published_locales ?: [Locales::default()];
    }

    public function isPublishedIn(string $locale): bool
    {
        return $this->isVisible() && in_array($locale, $this->publishedLocales(), true);
    }

    /** Content can be shown in this locale: approved translation, or the English fallback. */
    public function isAvailableIn(string $locale): bool
    {
        return $this->isPublishedIn($locale) || $this->isPublishedIn(Locales::default());
    }

    /** Records listable in a locale (own translation approved, or English fallback). */
    public function scopeAvailableIn(Builder $query, string $locale): Builder
    {
        $column = $this->qualifyColumn('published_locales');

        return $query->where(fn (Builder $q) => $q->whereJsonContains($column, $locale)
            ->orWhereJsonContains($column, Locales::default())
            ->orWhereNull($column));
    }
}
