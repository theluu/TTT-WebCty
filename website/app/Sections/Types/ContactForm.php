<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Service;
use App\Models\Technology;
use App\Support\Present;

class ContactForm extends SectionType
{
    public function key(): string
    {
        return 'contact_form';
    }

    public function label(): string
    {
        return 'Form liên hệ + thông tin';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::textarea('success', 'Thông báo gửi thành công'),
            Field::group('call', 'Thẻ đặt lịch', [Field::text('heading', 'Tiêu đề'), Field::textarea('text', 'Nội dung'), Field::text('button', 'Nhãn nút')]),
            Field::group('after', 'Thẻ sau khi liên hệ', [Field::text('heading', 'Tiêu đề'), Field::textarea('text', 'Nội dung')]),
            Field::text('channels_heading', 'Tiêu đề kênh liên hệ'),
        ];
    }

    public function hydrate(array $data): array
    {
        return [
            ...$data,
            'services' => Service::visible()->ordered()->get()->map(fn ($s) => Present::localize($s))->map(fn ($s) => ['slug' => $s->slug, 'title' => $s->short_title ?: $s->title])->all(),
            'technologies' => Technology::visible()->ordered()->get()->map(fn ($t) => Present::localize($t))->map(fn ($t) => ['slug' => $t->slug, 'name' => $t->name])->all(),
        ];
    }
}
