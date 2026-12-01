<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\SeoService;
use App\Support\Html;
use App\Support\Present;
use Inertia\Inertia;
use Inertia\Response;

class ServicesController extends Controller
{
    public function index(): Response
    {
        return $this->renderPage('services', 'services.index');
    }

    public function show(string $slug): Response
    {
        $service = Service::visible()->where('slug', $slug)->with('seo')->firstOrFail();
        $this->ensureAvailable($service);
        $fallback = ! $service->isPublishedIn(app()->getLocale());
        Present::localize($service);

        return Inertia::render('Services/Show', [
            'service' => [...Present::service($service), 'body' => Html::clean($service->body), 'highlights' => array_values((array) $service->highlights)],
            'others' => Service::visible()->ordered()->whereKeyNot($service->id)->get()->map(fn ($s) => Present::service($s))->all(),
            'fallback' => $fallback,
            'seo' => app(SeoService::class)->for($service, fn ($l) => route('services.show', ['locale' => $l, 'slug' => $slug]), [
                'title' => $service->title.' | Thuan Thanh Tech',
                'description' => $service->excerpt ?: $service->summary,
                'jsonld' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => $service->title,
                    'description' => $service->excerpt,
                    'provider' => ['@type' => 'Organization', 'name' => 'Thuan Thanh Tech', 'url' => url('/')],
                    'areaServed' => 'Worldwide',
                ],
            ]),
        ]);
    }
}
