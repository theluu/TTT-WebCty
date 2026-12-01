<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Market;
use App\Models\Post;
use App\Services\SeoService;
use App\Support\Html;
use App\Support\Present;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public const PER_PAGE = 9;

    public function index(Request $request): Response
    {
        $filters = [
            'q' => mb_substr(trim((string) $request->query('q', '')), 0, 100) ?: null,
            'category' => $this->slug($request->query('category')),
            'market' => $this->slug($request->query('market')),
        ];
        $filtered = array_filter($filters) !== [];

        $locale = app()->getLocale();
        $featured = ! $filtered && (int) $request->query('page', 1) === 1
            ? Post::visible()->availableIn($locale)->where('is_featured', true)->with(['category', 'markets', 'cover'])->latest('published_at')->first()
            : null;

        $posts = Post::visible()->availableIn($locale)
            ->with(['category', 'markets', 'cover'])
            ->when($featured, fn (Builder $q) => $q->whereKeyNot($featured->id))
            ->when($filters['category'], fn (Builder $q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($filters['market'], fn (Builder $q, $slug) => $q->whereHas('markets', fn ($m) => $m->where('slug', $slug)))
            ->when($filters['q'], function (Builder $q, string $term) {
                $like = '%'.mb_strtolower($term).'%';
                $q->where(fn ($w) => $w->whereRaw('LOWER(title) LIKE ?', [$like])->orWhereRaw('LOWER(excerpt) LIKE ?', [$like]));
            })
            ->latest('published_at')
            ->paginate(self::PER_PAGE)
            ->withQueryString()
            ->through(fn (Post $p) => Present::post($p));

        return $this->renderPage('blog', 'blog.index', [
            'blog' => [
                'featured' => $featured ? Present::post($featured) : null,
                'posts' => $posts,
                'categories' => Category::visible()->ordered()
                    ->whereHas('posts', fn (Builder $q) => $q->visible()->availableIn($locale))->get()->map(fn ($c) => ['slug' => $c->slug, 'name' => $c->name])->all(),
                'markets' => Market::visible()->ordered()
                    ->whereHas('posts', fn (Builder $q) => $q->visible()->availableIn($locale))->get()->map(fn ($m) => ['slug' => $m->slug, 'name' => $m->name])->all(),
                'filters' => $filters,
            ],
        ]);
    }

    public function show(string $slug): Response
    {
        $post = Post::visible()->where('slug', $slug)->with(['category', 'markets', 'cover', 'seo'])->firstOrFail();
        $this->ensureAvailable($post);
        $fallback = ! $post->isPublishedIn(app()->getLocale());
        Present::localize($post);

        $related = Post::visible()->availableIn(app()->getLocale())
            ->whereKeyNot($post->id)
            ->when($post->category_id, fn (Builder $q) => $q->where('category_id', $post->category_id))
            ->with(['category', 'markets', 'cover'])
            ->latest('published_at')
            ->limit(3)
            ->get();

        return Inertia::render('Blog/Show', [
            'post' => [...Present::post($post), 'body' => Html::clean($post->body), 'author' => $post->author_name],
            'related' => $related->map(fn (Post $p) => Present::post($p))->all(),
            'fallback' => $fallback,
            'seo' => app(SeoService::class)->for($post, fn ($l) => route('blog.show', ['locale' => $l, 'slug' => $slug]), [
                'title' => $post->title.' | Thuan Thanh Tech',
                'description' => $post->excerpt,
                'og_type' => 'article',
                'image' => $post->cover?->url,
                'jsonld' => array_filter([
                    '@context' => 'https://schema.org',
                    '@type' => 'BlogPosting',
                    'headline' => $post->title,
                    'description' => $post->excerpt,
                    'datePublished' => $post->published_at?->toIso8601String(),
                    'dateModified' => $post->updated_at?->toIso8601String(),
                    'image' => $post->cover ? url($post->cover->url) : null,
                    'author' => $post->author_name ? ['@type' => 'Person', 'name' => $post->author_name] : ['@type' => 'Organization', 'name' => 'Thuan Thanh Tech'],
                    'publisher' => ['@type' => 'Organization', 'name' => 'Thuan Thanh Tech', 'logo' => ['@type' => 'ImageObject', 'url' => url('/images/logo-3t.png')]],
                    'mainEntityOfPage' => route('blog.show', ['slug' => $slug]),
                ]),
            ]),
        ]);
    }

    private function slug(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^[a-z0-9-]{1,100}$/', $value) ? $value : null;
    }
}
