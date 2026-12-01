<?php

use App\Models\JobPosting;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

function publishPost(array $attrs = []): Post
{
    $post = Post::firstWhere('slug', 'software-outsourcing-costs-in-vietnam');
    $post->fill(array_merge([
        'body' => ['en' => '<h2>Pricing</h2><p>Text</p><script>alert(1)</script>'],
        'status' => 'published',
        'published_at' => now()->subHour(),
        'published_locales' => ['en'],
    ], $attrs))->save();

    return $post;
}

it('shows a published service', function () {
    $this->get('/en/services/staff-augmentation')->assertOk()->assertInertia(fn (Assert $p) => $p
        ->component('Services/Show')
        ->where('service.title', 'IT Staff Augmentation')
        ->has('others', 2)
        ->etc());
});

it('404s a draft or unknown service', function () {
    Service::where('slug', 'staff-augmentation')->update(['status' => 'draft']);
    $this->get('/en/services/staff-augmentation')->assertNotFound();
    $this->get('/en/services/nope')->assertNotFound();
});

it('shows a published product', function () {
    $this->get('/en/products/3t-erp')->assertOk()->assertInertia(fn (Assert $p) => $p
        ->component('Products/Show')
        ->where('product.title', '3T-ERP')
        ->has('product.highlights', 8)
        ->etc());
    Product::where('slug', '3t-erp')->update(['status' => 'draft']);
    $this->get('/en/products/3t-erp')->assertNotFound();
});

it('404s a draft blog post', function () {
    $this->get('/en/blog/software-outsourcing-costs-in-vietnam')->assertNotFound();
});

it('shows a published post with sanitized body', function () {
    publishPost();
    $this->get('/en/blog/software-outsourcing-costs-in-vietnam')->assertOk()->assertInertia(fn (Assert $p) => $p
        ->component('Blog/Show')
        ->where('post.title', 'Software Outsourcing Costs in Vietnam: Key Pricing Factors')
        ->where('post.body', fn ($html) => str_contains($html, '<h2>Pricing</h2>') && ! str_contains($html, '<script'))
        ->etc());
});

it('serves an untranslated post with English fallback and noindex', function () {
    publishPost();
    $this->get('/ko/blog/software-outsourcing-costs-in-vietnam')->assertOk()->assertInertia(fn (Assert $p) => $p
        ->where('seo.robots', 'noindex,follow')
        ->where('fallback', true)
        ->etc());
});

it('shows a published job and preselects it in the apply form', function () {
    $job = JobPosting::create(['slug' => 'java-developer', 'title' => ['en' => 'Java Developer'], 'description' => ['en' => '<p>Build APIs</p>'], 'location' => 'Hanoi', 'status' => 'published', 'published_at' => now()->subDay(), 'published_locales' => ['en']]);
    $this->get('/en/careers/java-developer')->assertOk()->assertInertia(fn (Assert $p) => $p
        ->component('Careers/Show')
        ->where('job.title', 'Java Developer')
        ->where('job.id', $job->id)
        ->has('apply.heading')
        ->etc());
});

it('404s a job past its closing date', function () {
    JobPosting::create(['slug' => 'old', 'title' => ['en' => 'Old'], 'status' => 'published', 'published_at' => now()->subMonth(), 'closes_at' => now()->subDay()]);
    $this->get('/en/careers/old')->assertNotFound();
});
