<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class Intro extends SectionType
{
    public function key(): string
    {
        return 'intro';
    }

    public function label(): string
    {
        return 'Giới thiệu (chữ + minh họa)';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::group('link', 'Nút (tùy chọn)', [Field::text('label', 'Nhãn'), Field::text('target', 'Đích (contact | careers.index | #anchor | URL)')]),
            Field::select('illustration', 'Minh họa', ['0' => 'Hình 1', '1' => 'Hình 2', '2' => 'Hình 3', '3' => 'Hình 4', '4' => 'Hình 5']),
        ];
    }
}
