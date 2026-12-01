<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\TeamMember;
use App\Support\Present;

class Team extends SectionType
{
    public function key(): string
    {
        return 'team';
    }

    public function label(): string
    {
        return 'Đội ngũ';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
        ];
    }

    public function hydrate(array $data): array
    {
        return [...$data, 'members' => TeamMember::visible()->ordered()->with('photo')->get()->map(fn ($m) => Present::teamMember($m))->all()];
    }

    public function isEmpty(array $props): bool
    {
        return $props['members'] === [];
    }
}
