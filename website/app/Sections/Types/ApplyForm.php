<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\JobPosting;
use App\Support\Present;

class ApplyForm extends SectionType
{
    public function key(): string
    {
        return 'apply_form';
    }

    public function label(): string
    {
        return 'Form ứng tuyển';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('lead', 'Mô tả ngắn'),
            Field::textarea('success', 'Thông báo gửi thành công'),
        ];
    }

    public function hydrate(array $data): array
    {
        return [...$data, 'jobs' => JobPosting::visible()->ordered()->get()->map(fn ($j) => Present::localize($j))->map(fn ($j) => ['id' => $j->id, 'title' => $j->title])->all()];
    }
}
