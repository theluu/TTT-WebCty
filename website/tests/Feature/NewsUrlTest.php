<?php

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LegacyContentSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->seed([DatabaseSeeder::class, LegacyContentSeeder::class]);
});

it('serves the news listing and articles under /news', function () {
    $this->get('/en/news')->assertOk();
    $this->get('/vi/news/gia-cong-phan-mem-tai-viet-nam')->assertOk();
    expect(route('blog.index', ['locale' => 'en']))->toEndWith('/en/news')
        ->and(route('blog.show', ['locale' => 'ja', 'slug' => 'x']))->toEndWith('/ja/news/x');
});

it('permanently redirects the old /blog URLs to /news', function (string $from, string $to) {
    $this->get($from)->assertStatus(301)->assertRedirect($to);
})->with([
    ['/en/blog', '/en/news'],
    ['/vi/blog?category=engineering&page=2', '/vi/news?category=engineering&page=2'],
    ['/ja/blog/staff-augmentation-vs-dedicated-teams', '/ja/news/staff-augmentation-vs-dedicated-teams'],
    ['/blog/staff-augmentation-vs-dedicated-teams', '/en/news/staff-augmentation-vs-dedicated-teams'],
]);

it('sends old-site article URLs straight to /news in one hop', function () {
    $this->get('/tin-tuc/86/gia-cong-phan-mem-tai-viet-nam.html')->assertStatus(301)->assertRedirect('/vi/news/gia-cong-phan-mem-tai-viet-nam');
});

it('lists /news URLs in the sitemap', function () {
    $this->get('/sitemap.xml')->assertSee('/vi/news/gia-cong-phan-mem-tai-viet-nam', false)->assertDontSee('/blog/', false);
});
