<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Product;
use App\Support\Present;

class Products extends SectionType
{
    public function key(): string
    {
        return 'products';
    }

    public function label(): string
    {
        return 'Sản phẩm';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
        ];
    }

    public function hydrate(array $data): array
    {
        return [...$data, 'products' => Product::visible()->ordered()->get()->map(fn ($p) => Present::product($p))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['products'] === [];
    }
}
