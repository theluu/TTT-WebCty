<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class ValueProposition extends SectionType
{
    public function key(): string
    {
        return 'value_prop';
    }

    public function label(): string
    {
        return 'Giá trị + danh sách tick';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::list('points', 'Các ý chính'),
        ];
    }
}
