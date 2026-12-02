<?php

namespace App\Http\Controllers;

use App\Services\PageContentService;
use App\Services\SeoService;
use App\Support\StructuredData;
use Inertia\Inertia;
use Inertia\Response;

abstract class Controller
{
    /** 404 unless the record has content for the current locale (approved translation or English fallback). */
    protected function ensureAvailable(\Illuminate\Database\Eloquent\Model $model): void
    {
        abort_unless($model->isAvailableIn(app()->getLocale()), 404);
    }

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
            $key === 'contact' ? ['@type' => 'ContactPage', 'url' => url()->current(), 'about' => ['@id' => url('/').'#organization']] : null,
            $faqs ? StructuredData::faq($faqs) : null,
        ]);

        return Inertia::render('Content', [
            'sections' => $sections,
            'seo' => app(SeoService::class)->for($page, fn ($l) => route($routeName, ['locale' => $l]), $seoOverrides),
            ...$extra,
        ]);
    }
}
