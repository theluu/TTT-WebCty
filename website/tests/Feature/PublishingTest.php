<?php

use App\Models\Category;
use App\Models\Faq;
use App\Models\JobPosting;
use App\Models\Post;
use Illuminate\Database\QueryException;

function makePost(array $attrs = []): Post
{
    return Post::create(array_merge([
        'slug' => 'p-'.uniqid(),
        'title' => ['en' => 'Hello'],
        'excerpt' => ['en' => 'Ex'],
        'body' => ['en' => '<p>Body</p>'],
        'status' => 'published',
        'published_at' => now()->subDay(),
        'published_locales' => ['en'],
    ], $attrs));
}

it('excludes drafts from visible()', function () {
    makePost(['status' => 'draft']);
    $pub = makePost();
    expect(Post::visible()->pluck('id')->all())->toBe([$pub->id]);
});

it('excludes scheduled posts from visible()', function () {
    makePost(['published_at' => now()->addDay()]);
    expect(Post::visible()->count())->toBe(0);
});

it('knows which locales a record is published in', function () {
    $post = makePost(['published_locales' => ['en']]);
    expect($post->isPublishedIn('en'))->toBeTrue()
        ->and($post->isPublishedIn('vi'))->toBeFalse();

    $post->update(['published_locales' => ['en', 'vi']]);
    expect($post->fresh()->isPublishedIn('vi'))->toBeTrue();
});

it('is never published in any locale while draft', function () {
    expect(makePost(['status' => 'draft'])->isPublishedIn('en'))->toBeFalse();
});

it('rejects duplicate slugs at the database level', function () {
    makePost(['slug' => 'same']);
    makePost(['slug' => 'same']);
})->throws(QueryException::class);

it('hides inactive toggleable records', function () {
    Faq::create(['question' => ['en' => 'Q1'], 'answer' => ['en' => 'A1'], 'group' => 'services', 'is_active' => false]);
    Faq::create(['question' => ['en' => 'Q2'], 'answer' => ['en' => 'A2'], 'group' => 'services', 'is_active' => true]);
    expect(Faq::visible()->get()->map->question)->toHaveCount(1);
});

it('returns translations with English fallback', function () {
    $post = makePost(['title' => ['en' => 'Hello', 'vi' => 'Xin chào']]);
    app()->setLocale('vi');
    expect($post->title)->toBe('Xin chào');
    app()->setLocale('ja');
    expect($post->title)->toBe('Hello');
});

it('relates posts to a category and markets', function () {
    $cat = Category::create(['slug' => 'guides', 'name' => ['en' => 'Guides']]);
    $post = makePost(['category_id' => $cat->id]);
    $post->markets()->create(['slug' => 'japan', 'name' => ['en' => 'Japan']]);
    expect($post->category->slug)->toBe('guides')
        ->and($post->markets()->count())->toBe(1);
});

it('stores job postings in the jobs table', function () {
    expect((new JobPosting)->getTable())->toBe('jobs');
});
