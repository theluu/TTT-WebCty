<?php

use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use Database\Seeders\ContentV3Seeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LegacyContentSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
    $this->seed([DatabaseSeeder::class, LegacyContentSeeder::class, TranslationSeeder::class, ContentV3Seeder::class]);
});

function sectionData(string $page, string $type, string $locale = 'en', int $n = 0): array
{
    return Page::firstWhere('key', $page)->sections()->where('type', $type)->orderBy('sort_order')->get()[$n]->getTranslation('data', $locale, false);
}

it('applies the v3 English copy from the SEO content sheet', function () {
    $this->get('/en')->assertInertia(fn (Assert $p) => $p
        ->where('sections.0.props.lead', 'Work with Vietnam-based engineers through flexible models built around your product goals, technical needs and delivery timeline.')
        ->where('seo.title', 'Software Outsourcing in Vietnam | Thuan Thanh Tech')
        ->where('seo.description', fn ($d) => str_contains($d, 'since 2016'))
        ->etc());
    expect(sectionData('home', 'value_prop')['heading'])->toBe('A Vietnam Software Development Partner Since 2016');
    expect(Faq::where('group', 'careers')->get()->map->getTranslation('question', 'en')->all())->toContain('Are positions onsite or remote?');
});

it('makes "Book a 30-Min Call" the primary CTA and "Get a Proposal" the secondary in every locale', function () {
    foreach (['en', 'vi', 'ja', 'ko'] as $locale) {
        $hero = sectionData('home', 'hero', $locale);
        expect($hero['primary']['target'])->toBe('booking')
            ->and($hero['secondary']['target'])->toBe('contact#form');
    }
    expect(sectionData('home', 'hero')['primary']['label'])->toBe('Book a 30-Min Call');
});

it('adds the home form and partner section, translated', function () {
    $this->get('/en')->assertInertia(fn (Assert $p) => $p
        ->where('sections', fn ($s) => collect($s)->pluck('type')->contains('quick_contact'))
        ->etc());
    expect(sectionData('home', 'intro')['heading'])->toBe('A Delivery Partner for Agencies and IT Companies');
    expect(sectionData('home', 'quick_contact', 'ja')['heading'])->not->toBe('Tell Us About Your Project');
});

it('publishes the confirmed company facts and contact details', function () {
    $glance = Page::firstWhere('key', 'about')->sections()->where('type', 'company_glance')->first();
    expect($glance->is_active)->toBeTrue();
    expect(collect($glance->getTranslation('data', 'en')['facts'])->pluck('value')->all())->toContain('2016', '300+');
    expect(Setting::allCached())->toMatchArray(['phone' => '(+84) 936 913 166', 'business_hours' => '8:30 AM – 6:00 PM']);
    expect(collect(sectionData('careers', 'job_facts')['facts']))->toHaveCount(2);
});

it('leaves no stale translations for the revised copy', function () {
    foreach (['vi', 'ja', 'ko'] as $locale) {
        expect(App\Support\TranslationBundle::export($locale))->toBe([]);
        expect(sectionData('home', 'hero', $locale)['lead'])->not->toBe(sectionData('home', 'hero', 'en')['lead']);
    }
});

it('describes the company and the contact page in structured data', function () {
    $this->get('/en/contact')->assertInertia(fn (Assert $p) => $p
        ->where('seo.jsonld', function ($ld) {
            $graph = collect($ld['@graph']);
            $org = $graph->firstWhere('@type', 'Organization');

            return $org['foundingDate'] === '2016'
                && $org['contactPoint']['telephone'] === '(+84) 936 913 166'
                && count($org['address']) === 3
                && $graph->contains('@type', 'ContactPage');
        })->etc());
});

it('is idempotent', function () {
    $before = sectionData('home', 'hero', 'vi');
    $count = Page::firstWhere('key', 'home')->sections()->count();
    $this->seed(ContentV3Seeder::class);
    expect(Page::firstWhere('key', 'home')->sections()->count())->toBe($count)
        ->and(sectionData('home', 'hero', 'vi'))->toBe($before);
});
