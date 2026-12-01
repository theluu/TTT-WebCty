<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\CaseStudy;
use App\Support\Present;

class CaseStudies extends SectionType
{
    public function key(): string
    {
        return 'case_studies';
    }

    public function label(): string
    {
        return 'Dự án tiêu biểu';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::select('variant', 'Kiểu thẻ', ['full' => 'Đầy đủ', 'compact' => 'Gọn']),
            Field::number('limit', 'Số lượng')->max(12),
        ];
    }

    public function hydrate(array $data): array
    {
        $items = CaseStudy::visible()->ordered()->with('image')->limit((int) ($data['limit'] ?? 3) ?: 3)->get();

        return [...$data, 'items' => $items->map(fn ($c) => Present::caseStudy($c))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['items'] === [];
    }
}
