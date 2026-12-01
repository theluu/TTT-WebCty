<?php

use App\Models\JobPosting;
use App\Models\Page;
use App\Models\Post;
use Database\Seeders\DatabaseSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

it('serves a sitemap with published content only', function () {
    $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('content-type', 'application/xml')->getContent();

    expect($xml)
        ->toContain('<loc>'.url('/en').'</loc>')
        ->toContain('<loc>'.url('/en/services').'</loc>')
        ->toContain('<loc>'.url('/en/services/staff-augmentation').'</loc>')
        ->toContain('<loc>'.url('/en/products/3t-erp').'</loc>')
        ->not->toContain('/en/blog/software-outsourcing-costs-in-vietnam')
        ->not->toContain('/en/privacy-policy')
        ->not->toContain('<loc>'.url('/vi/services').'</loc>');
});

it('lists a translated page once its locale is published, with alternates', function () {
    Page::where('key', 'services')->first()->update(['published_locales' => ['en', 'vi']]);
    $xml = $this->get('/sitemap.xml')->getContent();
    expect($xml)
        ->toContain('<loc>'.url('/vi/services').'</loc>')
        ->toContain('hreflang="vi" href="'.url('/vi/services').'"')
        ->toContain('hreflang="x-default" href="'.url('/en/services').'"');
});

it('includes published posts and open jobs', function () {
    Post::where('slug', 'qa-outsourcing-what-to-define')->first()->update(['status' => 'published', 'published_at' => now()->subDay()]);
    JobPosting::create(['slug' => 'qa-engineer', 'title' => ['en' => 'QA Engineer'], 'status' => 'published', 'published_at' => now()->subDay()]);
    JobPosting::create(['slug' => 'closed-role', 'title' => ['en' => 'Closed'], 'status' => 'published', 'published_at' => now()->subMonth(), 'closes_at' => now()->subDay()]);

    $xml = $this->get('/sitemap.xml')->getContent();
    expect($xml)->toContain('/en/blog/qa-outsourcing-what-to-define')
        ->toContain('/en/careers/qa-engineer')
        ->not->toContain('closed-role');
});

it('serves robots.txt pointing at the sitemap and hiding admin', function () {
    app()->detectEnvironment(fn () => 'production');
    $txt = $this->get('/robots.txt')->assertOk()->getContent();
    expect($txt)->toContain('Disallow: /admin')->toContain('Sitemap: '.url('/sitemap.xml'));
});

it('blocks all crawling outside production', function () {
    app()->detectEnvironment(fn () => 'staging');
    expect($this->get('/robots.txt')->getContent())->toContain("Disallow: /\n");
});

it('adds Organization and WebSite structured data on the home page', function () {
    $this->get('/en')->assertInertia(fn (Assert $p) => $p
        ->where('seo.jsonld', fn ($ld) => collect($ld['@graph'])->pluck('@type')->intersect(['Organization', 'WebSite'])->count() === 2)
        ->etc());
});

it('adds FAQPage structured data from published FAQs', function () {
    $this->get('/en/services')->assertInertia(fn (Assert $p) => $p
        ->where('seo.jsonld', fn ($ld) => ($faq = collect($ld['@graph'])->firstWhere('@type', 'FAQPage')) && count($faq['mainEntity']) === 5)
        ->etc());
});

it('emits JSON-LD in the server HTML', function () {
    $this->get('/en')->assertSee('application/ld+json', false)->assertSee('"@type":"Organization"', false);
});

it('refreshes cached page content after an admin edit', function () {
    $this->get('/en');
    $hero = Page::where('key', 'home')->first()->sections()->where('type', 'hero')->first();
    $hero->update(['data' => ['en' => [...$hero->getTranslation('data', 'en'), 'title' => 'Fresh title']]]);
    $this->get('/en')->assertInertia(fn (Assert $p) => $p->where('sections.0.props.title', 'Fresh title')->etc());
});

it('sends security headers', function () {
    $this->get('/en')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});
