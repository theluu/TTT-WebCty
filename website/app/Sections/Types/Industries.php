<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Industry;
use App\Support\Present;

class Industries extends SectionType
{
    public function key(): string
    {
        return 'industries';
    }

    public function label(): string
    {
        return 'Lĩnh vực';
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
        return [...$data, 'industries' => Industry::visible()->ordered()->get()->values()->map(fn ($i, $k) => Present::industry($i, $k))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['industries'] === [];
    }
}
