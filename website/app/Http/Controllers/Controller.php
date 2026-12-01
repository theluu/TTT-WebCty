<?php

namespace App\Http\Controllers;

use App\Services\PageContentService;
use App\Services\SeoService;
use Inertia\Inertia;
use Inertia\Response;

abstract class Controller
{
    /** Render one of the CMS pages (sections) with its SEO data. */
    protected function renderPage(string $key, string $routeName, array $extra = [], array $seoOverrides = []): Response
    {
        $content = app(PageContentService::class);
        $page = $content->page($key);

        return Inertia::render('Content', [
            'sections' => $content->sections($page),
            'seo' => app(SeoService::class)->for($page, fn ($l) => route($routeName, ['locale' => $l]), $seoOverrides),
            ...$extra,
        ]);
    }
}
