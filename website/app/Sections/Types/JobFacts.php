<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class JobFacts extends SectionType
{
    public function key(): string
    {
        return 'job_facts';
    }

    public function label(): string
    {
        return 'Thông tin cho ứng viên';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::repeater('facts', 'Thẻ thông tin', [Field::text('title', 'Tiêu đề')->required(), Field::textarea('text', 'Nội dung')->required()]),
        ];
    }

    public function isEmpty(array $props): bool
    {
        return empty($props['facts']);
    }
}
