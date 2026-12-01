<?php

namespace App\Models;

use App\Models\Concerns\Activatable;
use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class TeamMember extends Model
{
    use HasTranslations, Activatable, Ordered, \App\Models\Concerns\FlushesContentCache;

    protected $fillable = ['name', 'role', 'bio', 'linkedin_url', 'photo_id', 'sort_order', 'is_active', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['role', 'bio'];

    public function photo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_id');
    }
}
