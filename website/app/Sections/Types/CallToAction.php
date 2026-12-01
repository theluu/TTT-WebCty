<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class CallToAction extends SectionType
{
    public function key(): string
    {
        return 'cta';
    }

    public function label(): string
    {
        return 'Kêu gọi hành động (CTA)';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::group('primary', 'Nút chính', [Field::text('label', 'Nhãn'), Field::text('target', 'Đích')]),
            Field::group('secondary', 'Nút phụ', [Field::text('label', 'Nhãn'), Field::text('target', 'Đích')]),
        ];
    }
}
