<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\Faq;
use App\Support\Present;

class FaqList extends SectionType
{
    public function key(): string
    {
        return 'faq';
    }

    public function label(): string
    {
        return 'Câu hỏi thường gặp';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::select('group', 'Nhóm FAQ', ['services' => 'Dịch vụ', 'contact' => 'Liên hệ', 'careers' => 'Tuyển dụng', 'general' => 'Chung'])->required(),
        ];
    }

    public function hydrate(array $data): array
    {
        $faqs = Faq::visible()->where('group', $data['group'] ?? 'general')->ordered()->get();

        return [...$data, 'items' => $faqs->map(fn ($f) => Present::faq($f))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['items'] === [];
    }
}
