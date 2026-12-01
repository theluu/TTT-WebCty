<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Service;
use App\Support\Present;

class ServicesDetail extends SectionType
{
    public function key(): string
    {
        return 'services_detail';
    }

    public function label(): string
    {
        return 'Danh sách dịch vụ chi tiết';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
        ];
    }

    public function hydrate(array $data): array
    {
        return [...$data, 'services' => Service::visible()->ordered()->get()->map(fn ($s) => Present::service($s))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['services'] === [];
    }
}
