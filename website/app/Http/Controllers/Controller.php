<?php

namespace App\Http\Controllers;

use App\Services\PageContentService;
use App\Services\SeoService;
use App\Support\StructuredData;
use Inertia\Inertia;
use Inertia\Response;

abstract class Controller
{
    /** Render one of the CMS pages (sections) with its SEO data. */
    protected function renderPage(string $key, string $routeName, array $extra = [], array $seoOverrides = []): Response
    {
        $content = app(PageContentService::class);
        $page = $content->page($key);
        $sections = $content->sections($page);

        $faqs = collect($sections)->where('type', 'faq')->flatMap(fn ($s) => $s['props']['items'])->values()->all();
        $seoOverrides['jsonld'] ??= StructuredData::graph([
            StructuredData::organization(),
            $key === 'home' ? StructuredData::website() : null,
            $faqs ? StructuredData::faq($faqs) : null,
        ]);

        return Inertia::render('Content', [
            'sections' => $sections,
            'seo' => app(SeoService::class)->for($page, fn ($l) => route($routeName, ['locale' => $l]), $seoOverrides),
            ...$extra,
        ]);
    }
}
