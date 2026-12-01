<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Post;
use App\Support\Present;

class FeaturedPosts extends SectionType
{
    public function key(): string
    {
        return 'featured_posts';
    }

    public function label(): string
    {
        return 'Bài viết nổi bật';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::number('limit', 'Số lượng')->max(6),
        ];
    }

    public function hydrate(array $data): array
    {
        $posts = Post::visible()->availableIn(app()->getLocale())->where('is_featured', true)->with(['category', 'markets', 'cover'])
            ->latest('published_at')->limit((int) ($data['limit'] ?? 2) ?: 2)->get();

        return [...$data, 'posts' => $posts->map(fn ($p) => Present::post($p))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['posts'] === [];
    }
}
