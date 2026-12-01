<?php

use App\Models\Category;
use App\Models\Post;
use Database\Seeders\DatabaseSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->vi = Post::create(['slug' => 'chi-tieng-viet', 'title' => ['vi' => 'Bài chỉ có tiếng Việt'], 'excerpt' => ['vi' => 'Tóm tắt'],
        'body' => ['vi' => '<p>Nội dung</p>'], 'category_id' => Category::firstWhere('slug', 'engineering')->id,
        'status' => 'published', 'published_at' => now()->subDay(), 'published_locales' => ['vi']]);
    $this->en = Post::create(['slug' => 'english-only', 'title' => ['en' => 'English only'], 'category_id' => Category::firstWhere('slug', 'team-models')->id,
        'status' => 'published', 'published_at' => now()->subDays(2), 'published_locales' => ['en']]);
});

it('keeps a Vietnamese-only post out of other locales', function () {
    expect($this->vi->fresh()->published_locales)->toBe(['vi'])
        ->and($this->vi->fresh()->isPublishedIn('en'))->toBeFalse();
    $this->get('/en/blog/chi-tieng-viet')->assertNotFound();
    $this->get('/ja/blog/chi-tieng-viet')->assertNotFound();
});

it('serves a Vietnamese-only post on /vi with index and no English alternates', function () {
    $this->get('/vi/blog/chi-tieng-viet')->assertOk()->assertInertia(fn (Assert $p) => $p
        ->where('post.title', 'Bài chỉ có tiếng Việt')
        ->where('seo.robots', 'index,follow')
        ->where('seo.canonical', url('/vi/blog/chi-tieng-viet'))
        ->where('seo.hreflang', fn ($h) => collect($h)->pluck('href')->every(fn ($u) => str_contains($u, '/vi/')))
        ->etc());
});

it('lists posts per locale: own-language posts plus English fallbacks', function () {
    $this->get('/en/blog')->assertInertia(fn (Assert $p) => $p
        ->where('blog.posts.data', fn ($d) => collect($d)->pluck('slug')->doesntContain('chi-tieng-viet'))
        ->where('blog.posts.data', fn ($d) => collect($d)->pluck('slug')->contains('english-only'))->etc());
    $this->get('/vi/blog')->assertInertia(fn (Assert $p) => $p
        ->where('blog.posts.data', fn ($d) => collect($d)->pluck('slug')->contains('chi-tieng-viet'))
        ->where('blog.posts.data', fn ($d) => collect($d)->pluck('slug')->contains('english-only'))->etc());
});

it('only offers topic filters that have posts in the current language', function () {
    $this->get('/en/blog')->assertInertia(fn (Assert $p) => $p
        ->where('blog.categories', fn ($c) => collect($c)->pluck('slug')->all() === ['team-models'])->etc());
});

it('lists the Vietnamese-only post only under /vi in the sitemap', function () {
    $xml = $this->get('/sitemap.xml')->getContent();
    expect($xml)->toContain(url('/vi/blog/chi-tieng-viet'))->not->toContain(url('/en/blog/chi-tieng-viet'));
});
