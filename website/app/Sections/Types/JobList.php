<?php

namespace App\Sections\Types;

use App\Sections\Field;
use App\Sections\SectionType;
use App\Models\JobPosting;
use App\Support\Present;

class JobList extends SectionType
{
    public function key(): string
    {
        return 'job_list';
    }

    public function label(): string
    {
        return 'Danh sách việc làm';
    }

    public function schema(): array
    {
        return [
            Field::text('heading', 'Tiêu đề')->required(),
            Field::textarea('empty_text', 'Thông báo khi chưa có vị trí'),
        ];
    }

    public function hydrate(array $data): array
    {
        return [...$data, 'jobs' => JobPosting::visible()->ordered()->get()->map(fn ($j) => Present::job($j))->all()];
    }
}
