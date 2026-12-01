<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class BlogListing extends SectionType
{
    public function key(): string
    {
        return 'blog_listing';
    }

    public function label(): string
    {
        return 'Danh sách blog (bộ lọc + tìm kiếm)';
    }

    public function schema(): array
    {
        return [
            Field::text('featured_label', 'Nhãn bài nổi bật'),
            Field::text('empty_text', 'Thông báo khi không có bài'),
        ];
    }
}
