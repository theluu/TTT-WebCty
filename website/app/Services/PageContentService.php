<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PageSection;
use App\Sections\SectionRegistry;
use App\Support\ContentCache;
use App\Support\Locales;

class PageContentService
{
    /** Visible page by key or 404. */
    public function page(string $key): Page
    {
        return Page::query()->where('key', $key)->visible()->with(['sections', 'seo'])->firstOrFail();
    }

    /**
     * Active, non-empty sections hydrated for the current locale (falls back to English per section).
     *
     * @return array<int, array{id: int, type: string, props: array<string, mixed>}>
     */
    public function sections(Page $page): array
    {
        $locale = app()->getLocale();

        return ContentCache::remember("page.{$page->id}.{$locale}", fn () => $this->build($page, $locale));
    }

    /** @return array<int, array{id: int, type: string, props: array<string, mixed>}> */
    private function build(Page $page, string $locale): array
    {
        // Draft translations stay hidden until the page's locale is approved (published_locales).
        $dataLocale = $page->isPublishedIn($locale) ? $locale : Locales::default();

        return $page->sections
            ->filter(fn (PageSection $s) => $s->is_active && SectionRegistry::has($s->type))
            ->map(function (PageSection $s) use ($dataLocale) {
                $type = SectionRegistry::get($s->type);
                $data = $s->getTranslation('data', $dataLocale, false) ?: $s->getTranslation('data', Locales::default(), false);
                $props = $type->hydrate(is_array($data) ? $data : []);

                return $type->isEmpty($props) ? null : ['id' => $s->id, 'type' => $s->type, 'props' => $props];
            })
            ->filter()
            ->values()
            ->all();
    }
}
