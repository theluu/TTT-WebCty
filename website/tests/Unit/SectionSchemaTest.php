<?php

use App\Models\Service;
use App\Sections\SectionRegistry;
use Illuminate\Validation\ValidationException;

it('rejects hero data without a title', function () {
    SectionRegistry::get('hero')->validate(['lead' => 'x']);
})->throws(ValidationException::class);

it('accepts valid hero data', function () {
    $data = SectionRegistry::get('hero')->validate([
        'title' => 'Software Outsourcing in Vietnam',
        'lead' => 'Lead',
        'terminal' => ['command' => '3t team', 'highlight' => 'java', 'checks' => ['Matching profiles']],
    ]);
    expect($data['title'])->toBe('Software Outsourcing in Vietnam');
});

it('rejects a process section without steps', function () {
    SectionRegistry::get('process')->validate(['heading' => 'H', 'steps' => []]);
})->throws(ValidationException::class);

it('throws for an unknown section type', function () {
    SectionRegistry::get('carousel');
})->throws(InvalidArgumentException::class);

it('lists every registered type with a Vietnamese label', function () {
    $types = SectionRegistry::options();
    expect($types)->toHaveKeys(['hero', 'process', 'faq', 'cta', 'engagement_models', 'blog_listing'])
        ->and($types['hero'])->toBeString();
});

it('hydrates engagement models with visible services only', function () {
    Service::create(['slug' => 'a', 'title' => ['en' => 'A'], 'status' => 'published', 'published_at' => now()->subDay(), 'sort_order' => 1]);
    Service::create(['slug' => 'b', 'title' => ['en' => 'B'], 'status' => 'draft']);
    $props = SectionRegistry::get('engagement_models')->hydrate(['heading' => 'H']);
    expect($props['services'])->toHaveCount(1)
        ->and($props['services'][0]['slug'])->toBe('a');
});

it('marks a data-driven section empty when nothing is visible', function () {
    $type = SectionRegistry::get('case_studies');
    expect($type->isEmpty($type->hydrate(['heading' => 'Work'])))->toBeTrue();
});
