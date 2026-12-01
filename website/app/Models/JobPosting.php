<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Ordered;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class JobPosting extends Model
{
    use HasTranslations, Publishable, Ordered, HasSeo;

    protected $table = 'jobs';

    protected $fillable = ['slug', 'title', 'summary', 'description', 'department', 'location', 'employment_type', 'work_mode', 'closes_at', 'is_featured', 'sort_order', 'status', 'published_at', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['title', 'summary', 'description'];

    protected function casts(): array
    {
        return [
            'closes_at' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function applications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }
}
