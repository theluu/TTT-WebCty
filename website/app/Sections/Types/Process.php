<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class Process extends SectionType
{
    public function key(): string
    {
        return 'process';
    }

    public function label(): string
    {
        return 'Quy trình các bước';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::select('variant', 'Bố cục', ['s5' => '5 cột', 's4' => '4 cột']),
            Field::repeater('steps', 'Các bước', [Field::text('title', 'Tiêu đề')->required(), Field::textarea('text', 'Mô tả')])->min(1)->required(),
        ];
    }
}
