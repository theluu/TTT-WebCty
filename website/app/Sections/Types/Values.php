<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class Values extends SectionType
{
    public function key(): string
    {
        return 'values';
    }

    public function label(): string
    {
        return 'Tầm nhìn, sứ mệnh & giá trị cốt lõi';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::repeater('pillars', 'Tầm nhìn / Sứ mệnh', [Field::text('title', 'Tiêu đề')->required(), Field::textarea('text', 'Nội dung')->required()])->max(4),
            Field::repeater('items', 'Giá trị cốt lõi', [Field::text('title', 'Tên giá trị')->required(), Field::textarea('text', 'Mô tả')->required()]),
        ];
    }

    public function isEmpty(array $props): bool
    {
        return empty($props['pillars']) && empty($props['items']);
    }
}
