<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Technology;
use App\Support\Present;

class Technologies extends SectionType
{
    public function key(): string
    {
        return 'technologies';
    }

    public function label(): string
    {
        return 'Chuyên môn công nghệ';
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
        return [...$data, 'technologies' => Technology::visible()->ordered()->get()->map(fn ($t) => Present::technology($t))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['technologies'] === [];
    }
}
