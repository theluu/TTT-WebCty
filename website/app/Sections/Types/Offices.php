<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Office;
use App\Support\Present;

class Offices extends SectionType
{
    public function key(): string
    {
        return 'offices';
    }

    public function label(): string
    {
        return 'Văn phòng';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('badge', 'Dòng chứng nhận'),
            Field::text('link_label', 'Nhãn liên kết tuyển dụng'),
        ];
    }

    public function hydrate(array $data): array
    {
        return [...$data, 'offices' => Office::visible()->ordered()->get()->map(fn ($o) => Present::office($o))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['offices'] === [];
    }
}
