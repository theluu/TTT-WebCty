<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class ProcessIntro extends SectionType
{
    public function key(): string
    {
        return 'process_intro';
    }

    public function label(): string
    {
        return 'Quy trình (chỉ tiêu đề + mô tả)';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
        ];
    }
}
