<?php

use App\Models\Post;
use Database\Seeders\DatabaseSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    Post::query()->update(['status' => 'published', 'published_at' => now()->subDay(), 'published_locales' => json_encode(['en'])]);
});

it('features one post and lists the rest, 9 per page', function () {
    $this->get('/en/blog')->assertInertia(fn (Assert $p) => $p
        ->has('blog.featured.slug')
        ->has('blog.posts.data', 9)
        ->where('blog.posts.total', 10)
        ->where('blog.posts.last_page', 2)
        ->etc());
});

it('filters by category', function () {
    $this->get('/en/blog?category=team-models')->assertInertia(fn (Assert $p) => $p
        ->where('blog.featured', null)
        ->where('blog.posts.total', 2)
        ->where('blog.filters.category', 'team-models')
        ->etc());
});

it('filters by market', function () {
    $this->get('/en/blog?market=vietnam')->assertInertia(fn (Assert $p) => $p->where('blog.posts.total', 0)->etc());
    $this->get('/en/blog?market=us-uk')->assertInertia(fn (Assert $p) => $p->where('blog.posts.total', 11)->etc());
});

it('searches titles and excerpts case-insensitively', function () {
    $this->get('/en/blog?q=SHOPIFY')->assertInertia(fn (Assert $p) => $p
        ->where('blog.posts.total', 1)
        ->where('blog.posts.data.0.slug', 'shopify-development-outsourcing')
        ->etc());
});

it('ignores malformed filter values', function () {
    $this->get('/en/blog?category=%27%20OR%201%3D1&market[]=x')->assertOk()->assertInertia(fn (Assert $p) => $p
        ->where('blog.filters.category', null)
        ->where('blog.filters.market', null)
        ->etc());
});

it('keeps filters in pagination links', function () {
    Post::query()->update(['category_id' => Post::first()->category_id]);
    $this->get('/en/blog?category=software-outsourcing')->assertInertia(fn (Assert $p) => $p
        ->where('blog.posts.links', fn ($links) => str_contains(collect($links)->pluck('url')->filter()->implode(' '), 'category=software-outsourcing'))
        ->etc());
});
