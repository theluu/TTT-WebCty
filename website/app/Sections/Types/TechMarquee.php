<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class TechMarquee extends SectionType
{
    public function key(): string
    {
        return 'tech_marquee';
    }

    public function label(): string
    {
        return 'Dải logo công nghệ chạy ngang';
    }

    public function schema(): array
    {
        return [
            Field::list('items', 'Công nghệ (tên trùng logo có sẵn)')->required()->min(1),
        ];
    }
}
