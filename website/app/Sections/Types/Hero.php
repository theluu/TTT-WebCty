<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class Hero extends SectionType
{
    public function key(): string
    {
        return 'hero';
    }

    public function label(): string
    {
        return 'Hero đầu trang';
    }

    public function schema(): array
    {
        return [
            Field::text('eyebrow', 'Dòng nhỏ phía trên'),
            Field::text('title', 'Tiêu đề H1')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::select('variant', 'Kiểu', ['default' => 'Có minh họa terminal', 'small' => 'Gọn (không minh họa)']),
            Field::group('primary', 'Nút chính', [Field::text('label', 'Nhãn'), Field::text('target', 'Đích (contact | contact#form | #anchor | URL)')]),
            Field::group('secondary', 'Nút phụ', [Field::text('label', 'Nhãn'), Field::text('target', 'Đích')]),
            Field::group('terminal', 'Minh họa terminal', [Field::text('command', 'Lệnh'), Field::text('highlight', 'Phần tô màu'), Field::list('checks', 'Các dòng ✓')]),
        ];
    }
}
