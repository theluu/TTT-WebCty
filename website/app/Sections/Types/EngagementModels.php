<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Service;
use App\Support\Present;

class EngagementModels extends SectionType
{
    public function key(): string
    {
        return 'engagement_models';
    }

    public function label(): string
    {
        return 'Mô hình hợp tác (thẻ dịch vụ)';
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
