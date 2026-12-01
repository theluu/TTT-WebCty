<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Page;
use App\Models\Setting;
use App\Sections\SectionRegistry;
use App\Services\SeoService;
use App\Support\Html;
use App\Support\Present;
use Inertia\Inertia;
use Inertia\Response;

class CareersController extends Controller
{
    public function index(): Response
    {
        return $this->renderPage('careers', 'careers.index');
    }

    public function show(string $slug): Response
    {
        $job = JobPosting::visible()->where('slug', $slug)->with('seo')->firstOrFail();
        $this->ensureAvailable($job);
        $fallback = ! $job->isPublishedIn(app()->getLocale());
        Present::localize($job);

        return Inertia::render('Careers/Show', [
            'job' => [...Present::job($job), 'description' => Html::clean($job->description)],
            'apply' => $this->applySection(),
            'fallback' => $fallback,
            'seo' => app(SeoService::class)->for($job, fn ($l) => route('careers.show', ['locale' => $l, 'slug' => $slug]), [
                'title' => $job->title.' | Careers at Thuan Thanh Tech',
                'description' => $job->summary,
                'jsonld' => array_filter([
                    '@context' => 'https://schema.org',
                    '@type' => 'JobPosting',
                    'title' => $job->title,
                    'description' => Html::clean($job->description) ?: (string) $job->summary,
                    'datePosted' => $job->published_at?->toDateString(),
                    'validThrough' => $job->closes_at?->endOfDay()->toIso8601String(),
                    'employmentType' => $job->employment_type,
                    'hiringOrganization' => ['@type' => 'Organization', 'name' => Setting::get('legal_name', 'Thuan Thanh Tech'), 'sameAs' => url('/')],
                    'jobLocation' => $job->location ? ['@type' => 'Place', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => $job->location, 'addressCountry' => 'VN']] : null,
                ]),
            ]),
        ]);
    }

    /** Re-use the careers page "apply_form" section copy for the job detail page. */
    private function applySection(): array
    {
        $section = Page::where('key', 'careers')->first()?->sections->firstWhere('type', 'apply_form');
        $data = $section ? ($section->getTranslation('data', app()->getLocale(), false) ?: $section->getTranslation('data', 'en', false)) : [];

        return SectionRegistry::get('apply_form')->hydrate(($data ?: []) + ['heading' => __('Apply for this role')]);
    }
}
