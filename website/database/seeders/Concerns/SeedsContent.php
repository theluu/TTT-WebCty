<?php

namespace Database\Seeders\Concerns;

trait SeedsContent
{
    /** English-only translation value; other locales fall back to EN until translated in the admin. */
    protected function en(mixed $value): array
    {
        return ['en' => $value];
    }

    /** Fields shared by published, EN-only records. */
    protected function published(): array
    {
        return ['status' => 'published', 'published_at' => now(), 'published_locales' => ['en']];
    }

    protected function draft(): array
    {
        return ['status' => 'draft', 'published_at' => null, 'published_locales' => []];
    }
}
