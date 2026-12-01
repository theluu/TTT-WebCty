<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class Media extends Model
{
    use HasTranslations, \App\Models\Concerns\FlushesContentCache;

    protected $table = 'media';

    protected $fillable = ['disk', 'path', 'filename', 'mime', 'size', 'width', 'height', 'alt', 'uploaded_by'];

    /** @var array<int, string> */
    public array $translatable = ['alt'];

    protected $appends = ['url'];

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /** @return array{src: string, alt: string, width: ?int, height: ?int} */
    public function toImage(): array
    {
        return ['src' => $this->url, 'alt' => (string) $this->alt, 'width' => $this->width, 'height' => $this->height];
    }
}
