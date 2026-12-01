<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PageSection extends Model
{
    use HasTranslations, \App\Models\Concerns\FlushesContentCache;

    protected $fillable = ['page_id', 'type', 'anchor', 'data', 'sort_order', 'is_active'];

    /** @var array<int, string> */
    public array $translatable = ['data'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function page(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
