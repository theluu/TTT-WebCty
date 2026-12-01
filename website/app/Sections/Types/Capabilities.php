<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class Capabilities extends SectionType
{
    public function key(): string
    {
        return 'capabilities';
    }

    public function label(): string
    {
        return 'Năng lực + số liệu';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::repeater('stats', 'Số liệu', [Field::number('value', 'Giá trị')->required(), Field::text('label', 'Nhãn')->required()])->max(4),
            Field::list('chips', 'Nhãn năng lực'),
        ];
    }
}
