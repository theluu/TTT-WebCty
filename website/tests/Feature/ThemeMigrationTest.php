<?php

use App\Models\Page;
use App\Models\PageSection;
use App\Sections\SectionRegistry;
use Illuminate\Validation\ValidationException;

it('remaps legacy dark themes to the Design V2 palette', function () {
    $page = Page::create(['key' => 'x', 'title' => ['en' => 'X'], 'status' => 'published']);
    $s = $page->sections()->create(['type' => 'cta', 'data' => ['en' => ['heading' => 'H', 'theme' => 'rd'], 'vi' => ['heading' => 'H', 'theme' => 'dk2']]]);

    (require database_path('migrations/2026_12_01_070000_remap_section_themes_to_design_v2.php'))->up();

    $s = PageSection::find($s->id);
    expect($s->getTranslation('data', 'en')['theme'])->toBe('nv')
        ->and($s->getTranslation('data', 'vi')['theme'])->toBe('gy');
});

it('only accepts Design V2 themes', function () {
    SectionRegistry::get('cta')->validate(['heading' => 'H', 'theme' => 'dk']);
})->throws(ValidationException::class);
