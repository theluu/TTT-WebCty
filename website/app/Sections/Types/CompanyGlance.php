<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class CompanyGlance extends SectionType
{
    public function key(): string
    {
        return 'company_glance';
    }

    public function label(): string
    {
        return 'Thông tin doanh nghiệp';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::repeater('facts', 'Thông tin', [Field::text('label', 'Nhãn')->required(), Field::text('value', 'Giá trị')->required()]),
        ];
    }

    public function isEmpty(array $props): bool
    {
        return empty($props['facts']);
    }
}
