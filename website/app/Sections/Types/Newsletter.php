<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class Newsletter extends SectionType
{
    public function key(): string
    {
        return 'newsletter';
    }

    public function label(): string
    {
        return 'Đăng ký nhận bản tin';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::text('success', 'Thông báo thành công'),
        ];
    }
}
