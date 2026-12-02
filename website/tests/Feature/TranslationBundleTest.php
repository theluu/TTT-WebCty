<?php

use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Support\TranslationBundle;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LegacyContentSeeder;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
    $this->seed([DatabaseSeeder::class, LegacyContentSeeder::class]);
});

it('exports only copy, keyed by stable identifiers', function () {
    $ja = TranslationBundle::export('ja');
    expect($ja)->toHaveKey('service:staff-augmentation:title')
        ->toHaveKey('section:home:hero:0:title')
        ->toHaveKey('section:home:process:0:steps.0.title')
        ->not->toHaveKey('section:home:hero:0:primary.target')
        ->not->toHaveKey('section:home:hero:0:terminal.command')
        ->not->toHaveKey('section:home:hero:0:theme');
    expect(collect($ja)->keys()->filter(fn ($k) => str_starts_with($k, 'section:home:tech_marquee')))->toBeEmpty();
});

it('exports Vietnamese-source posts for English', function () {
    $en = TranslationBundle::export('en', 'posts');
    expect($en['post:gia-cong-phan-mem-tai-viet-nam:title'])->toBe('Gia Công Phần Mềm Tại Việt Nam');
});

it('applies translations, keeps configuration and approves the locale', function () {
    TranslationBundle::apply('ja', [
        'section:home:hero:0:title' => 'ベトナムのソフトウェア開発',
        'service:staff-augmentation:title' => 'ITスタッフ増強',
        'product:3t-erp:highlights.1' => '販売・流通',
        'page:home:title' => 'ホーム',
    ]);

    $hero = Page::firstWhere('key', 'home')->sections()->where('type', 'hero')->first();
    $ja = $hero->getTranslation('data', 'ja');
    expect($ja['title'])->toBe('ベトナムのソフトウェア開発')
        ->and($ja['primary']['target'])->toBe('contact')
        ->and($ja['terminal']['command'])->toBe('3t team --stack');

    $service = Service::firstWhere('slug', 'staff-augmentation');
    expect($service->getTranslation('title', 'ja'))->toBe('ITスタッフ増強')
        ->and($service->published_locales)->toContain('ja')->toContain('en');
    expect(Page::firstWhere('key', 'home')->published_locales)->toContain('ja');

    $this->get('/ja')->assertInertia(fn (Assert $p) => $p
        ->where('sections.0.props.title', 'ベトナムのソフトウェア開発')
        ->where('seo.robots', 'index,follow')->etc());

    expect(TranslationBundle::export('ja'))->not->toHaveKey('section:home:hero:0:title');
});

it('sanitizes translated HTML and publishes a Vietnamese post in English', function () {
    TranslationBundle::apply('en', [
        'post:gia-cong-phan-mem-tai-viet-nam:title' => 'Software Outsourcing in Vietnam',
        'post:gia-cong-phan-mem-tai-viet-nam:body' => '<p>Text</p><script>alert(1)</script>',
    ]);
    $post = Post::firstWhere('slug', 'gia-cong-phan-mem-tai-viet-nam');
    expect($post->getTranslation('body', 'en'))->toContain('<p>Text</p>')->not->toContain('script')
        ->and($post->published_locales)->toEqualCanonicalizing(['vi', 'en']);
    $this->get('/en/blog/gia-cong-phan-mem-tai-viet-nam')->assertOk()
        ->assertInertia(fn (Assert $p) => $p->where('post.title', 'Software Outsourcing in Vietnam')->etc());
});

it('matches FAQs by their English question', function () {
    $key = collect(TranslationBundle::export('ko'))->keys()->first(fn ($k) => str_starts_with($k, 'faq:contact:') && str_ends_with($k, ':question'));
    TranslationBundle::apply('ko', [$key => '문의 시 어떤 정보를 포함해야 하나요?']);
    expect(Faq::where('group', 'contact')->get()->map->getTranslation('question', 'ko', false)->filter()->first())->toBe('문의 시 어떤 정보를 포함해야 하나요?');
});

it('decodes HTML entities in plain-text translations', function () {
    TranslationBundle::apply('ja', ['technology:qa-testing:name' => 'QA &amp; テスト']);
    expect(App\Models\Technology::firstWhere('slug', 'qa-testing')->getTranslation('name', 'ja'))->toBe('QA & テスト');
});
