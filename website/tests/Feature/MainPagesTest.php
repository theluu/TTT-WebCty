<?php

use App\Models\CaseStudy;
use App\Models\Page;
use Database\Seeders\DatabaseSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

dataset('pages', [
    'home' => ['/en', 'home'],
    'services' => ['/en/services', 'services'],
    'about' => ['/en/about-us', 'about'],
    'careers' => ['/en/careers', 'careers'],
    'blog' => ['/en/news', 'blog'],
    'contact' => ['/en/contact', 'contact'],
]);

it('renders each main page from its sections', function (string $url) {
    $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Content')
        ->where('sections.0.type', 'hero')
        ->has('sections.0.props.title')
        ->etc());
})->with('pages');

it('contains no demo links', function (string $url) {
    $html = $this->get($url)->getContent();
    expect($html)->not->toContain('claude.ai/artifact');
})->with('pages');

it('uses the page SEO title', function () {
    $this->get('/en')->assertInertia(fn (Assert $page) => $page
        ->where('seo.title', 'Software Outsourcing in Vietnam | Thuan Thanh Tech')
        ->etc());
});

it('skips inactive sections', function () {
    $this->get('/en/about-us')->assertInertia(fn (Assert $page) => $page
        ->where('sections', fn ($s) => collect($s)->pluck('type')->doesntContain('company_glance'))
        ->etc());
});

it('skips data-driven sections with nothing published', function () {
    $this->get('/en')->assertInertia(fn (Assert $page) => $page
        ->where('sections', fn ($s) => collect($s)->pluck('type')->doesntContain('case_studies'))
        ->etc());
});

it('shows a data-driven section once content is published', function () {
    CaseStudy::create(['slug' => 'x', 'title' => ['en' => 'Approved project'], 'status' => 'published', 'published_at' => now()->subMinute()]);
    $this->get('/en')->assertInertia(fn (Assert $page) => $page
        ->where('sections', fn ($s) => collect($s)->pluck('type')->contains('case_studies'))
        ->etc());
});

it('returns 404 for a draft page', function () {
    $this->get('/en/privacy-policy')->assertNotFound();
    Page::where('key', 'privacy')->update(['status' => 'published', 'published_at' => now()->subMinute()]);
    $this->get('/en/privacy-policy')->assertOk();
});

it('falls back to English with noindex for an untranslated locale', function () {
    $this->get('/vi/services')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('sections.0.props.title', 'Software Outsourcing Services for Your Development Roadmap')
        ->where('seo.robots', 'noindex,follow')
        ->where('seo.canonical', url('/en/services'))
        ->etc());
});

it('indexes a locale once its translation is published', function () {
    $page = Page::where('key', 'services')->first();
    $page->update(['published_locales' => ['en', 'vi']]);
    $this->get('/vi/services')->assertInertia(fn (Assert $p) => $p
        ->where('seo.robots', 'index,follow')
        ->where('seo.canonical', url('/vi/services'))
        ->etc());
});

it('renders section HTML on the server when SSR is off (root view has the page data)', function () {
    $this->get('/en')->assertSee('data-page', false)->assertSee('Software Outsourcing in Vietnam, Built Around Your Team', false);
});
