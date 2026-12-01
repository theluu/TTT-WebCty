<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaInfo
{
    /** Metadata for a file on the public disk (used to output width/height and avoid layout shift). */
    public static function read(string $path, string $disk = 'public'): array
    {
        $storage = Storage::disk($disk);
        $full = $storage->path($path);
        $size = @getimagesize($full) ?: [null, null];

        return [
            'disk' => $disk,
            'filename' => basename($path),
            'mime' => $storage->mimeType($path) ?: 'application/octet-stream',
            'size' => $storage->size($path),
            'width' => $size[0],
            'height' => $size[1],
        ];
    }
}
