<?php

namespace App\Models\Concerns;

use App\Support\Locales;
use Illuminate\Database\Eloquent\Builder;

/** On/off visibility with per-locale publishing for simple content. */
trait Activatable
{
    public function initializeActivatable(): void
    {
        $this->mergeCasts(['is_active' => 'boolean', 'published_locales' => 'array']);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('is_active'), true);
    }

    public function isVisible(): bool
    {
        return (bool) $this->is_active;
    }

    public function isPublishedIn(string $locale): bool
    {
        return $this->isVisible()
            && ($locale === Locales::default() || in_array($locale, $this->published_locales ?? [], true));
    }
}
