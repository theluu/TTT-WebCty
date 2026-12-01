<?php

namespace App\Support;

use Stevebauman\Purify\Facades\Purify;

class Html
{
    /** Sanitize admin-authored rich text before it reaches the browser (defence in depth: also sanitized on save). */
    public static function clean(?string $html): string
    {
        return $html ? Purify::clean($html) : '';
    }
}
