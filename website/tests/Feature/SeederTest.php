<?php

use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\JobPosting;
use App\Models\Menu;
use App\Models\Office;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Technology;
use App\Sections\SectionRegistry;
use Database\Seeders\DatabaseSeeder;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

it('publishes nothing that still contains a placeholder', function () {
    $visibleText = collect()
        ->merge(PageSection::where('is_active', true)->whereHas('page', fn ($q) => $q->visible())->pluck('data'))
        ->merge(Service::visible()->get()->map->toArray())
        ->merge(Product::visible()->get()->map->toArray())
        ->merge(Faq::visible()->get()->map->toArray())
        ->merge(Technology::visible()->get()->map->toArray())
        ->merge(Office::visible()->get()->map->toArray())
        ->toJson();

    expect($visibleText)->not->toContain('[APPROVED')
        ->not->toContain('[CONFIRM')
        ->not->toContain('TBC]')
        ->not->toContain('[VERIFIED');
});

it('keeps unverified business content unpublished', function () {
    expect(TeamMember::visible()->count())->toBe(0)
        ->and(CaseStudy::visible()->count())->toBe(0)
        ->and(JobPosting::visible()->count())->toBe(0)
        ->and(Post::visible()->count())->toBe(0)
        ->and(Post::count())->toBe(11)
        ->and(Page::where('key', 'privacy')->visible()->exists())->toBeFalse();
});

it('publishes the confirmed catalogue', function () {
    expect(Service::visible()->count())->toBe(3)
        ->and(Product::visible()->count())->toBe(4)
        ->and(Technology::visible()->count())->toBe(6);
});

it('creates the six main pages with valid sections', function () {
    foreach (['home', 'services', 'about', 'careers', 'blog', 'contact'] as $key) {
        $page = Page::where('key', $key)->firstOrFail();
        expect($page->isVisible())->toBeTrue();
        foreach ($page->sections as $section) {
            SectionRegistry::get($section->type)->validate($section->getTranslation('data', 'en'));
        }
    }
});

it('creates header and footer menus', function () {
    expect(Menu::where('key', 'header')->first()->items)->toHaveCount(5)
        ->and(Menu::whereIn('key', ['footer_services', 'footer_company'])->count())->toBe(2);
});

it('is idempotent', function () {
    $this->seed(DatabaseSeeder::class);
    expect(Service::count())->toBe(3)->and(Page::count())->toBe(7);
});
