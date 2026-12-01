<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Market;
use App\Models\Post;
use App\Support\Present;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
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

        $featured = ! $filtered && (int) $request->query('page', 1) === 1
            ? Post::visible()->where('is_featured', true)->with(['category', 'markets', 'cover'])->latest('published_at')->first()
            : null;

        $posts = Post::visible()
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
                'categories' => Category::visible()->ordered()->get()->map(fn ($c) => ['slug' => $c->slug, 'name' => $c->name])->all(),
                'markets' => Market::visible()->ordered()->get()->map(fn ($m) => ['slug' => $m->slug, 'name' => $m->name])->all(),
                'filters' => $filters,
            ],
        ]);
    }

    public function show(string $slug): Response
    {
        abort(404);
    }

    private function slug(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^[a-z0-9-]{1,100}$/', $value) ? $value : null;
    }
}
