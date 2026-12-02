<?php

namespace App\Sections\Types;

use App\Models\Service;
use App\Sections\Field;
use App\Sections\SectionType;
use App\Support\Present;

/** Short enquiry form (name, email, service, details) that posts to the Contact form endpoint. */
class QuickContact extends SectionType
{
    public function key(): string
    {
        return 'quick_contact';
    }

    public function label(): string
    {
        return 'Form liên hệ nhanh (4 trường)';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::textarea('success', 'Thông báo gửi thành công'),
            Field::text('helper', 'Dòng gợi ý dưới nút gửi'),
            Field::text('helper_link', 'Nhãn link đặt lịch gọi'),
        ];
    }

    public function hydrate(array $data): array
    {
        return [
            ...$data,
            'services' => Service::visible()->ordered()->get()->map(fn ($s) => Present::localize($s))->map(fn ($s) => ['slug' => $s->slug, 'title' => $s->short_title ?: $s->title])->all(),
        ];
    }
}
