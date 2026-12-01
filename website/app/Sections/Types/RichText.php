<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;

class RichText extends SectionType
{
    public function key(): string
    {
        return 'rich_text';
    }

    public function label(): string
    {
        return 'Nội dung tự do (rich text)';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề'),
            Field::textarea('html', 'Nội dung HTML')->max(100000),
        ];
    }

    public function hydrate(array $data): array
    {
        return [...$data, 'html' => \Stevebauman\Purify\Facades\Purify::clean($data['html'] ?? '')];
    }
}
