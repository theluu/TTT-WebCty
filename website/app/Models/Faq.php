<?php

namespace App\Models;

use App\Models\Concerns\Activatable;
use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Faq extends Model
{
    use HasTranslations, Activatable, Ordered, \App\Models\Concerns\FlushesContentCache;

    protected $fillable = ['group', 'question', 'answer', 'sort_order', 'is_active', 'published_locales'];

    /** @var array<int, string> */
    public array $translatable = ['question', 'answer'];
}
