<?php

namespace App\Support;

use App\Models\JobPosting;
use App\Models\Post;

/**
 * 301 targets for URLs of the previous website (Vietnamese, no locale prefix),
 * so links in search results and social posts keep working after the switch.
 */
class LegacyUrls
{
    /** loai-tin/{id} (category pages) => new path under /vi */
    private const CATEGORIES = [
        27 => 'about-us', 28 => 'about-us', 30 => 'about-us',
        13 => 'services', 9 => 'services', 38 => 'services', 47 => 'services', 48 => 'services', 63 => 'services',
        39 => 'products/iet-edu-electronic-contact-book', 40 => 'products/3t-elib-digital-library',
        45 => 'products/3t-elearning-lms', 41 => 'products/3t-erp',
        49 => 'blog', 50 => 'blog', 51 => 'blog',
    ];

    /** tin-tuc/{id} pages that were service descriptions on the old site */
    private const SERVICE_ARTICLES = [21, 33, 34];

    public static function target(string $path): ?string
    {
        $path = trim($path, '/');

        if ($path === 'lienhe') {
            return '/vi/contact';
        }
        if (str_starts_with($path, 'tuyen-dung/')) {
            return '/vi/careers';
        }
        if (preg_match('#^loai-tin/(\d+)/[^/]+\.html$#', $path, $m)) {
            return '/vi/'.(self::CATEGORIES[(int) $m[1]] ?? '');
        }
        if (preg_match('#^tin-tuc/(\d+)/([a-z0-9-]+)\.html$#', $path, $m)) {
            if (in_array((int) $m[1], self::SERVICE_ARTICLES, true)) {
                return '/vi/services';
            }
            if (Post::visible()->where('slug', $m[2])->exists()) {
                return '/vi/blog/'.$m[2];
            }
            if (str_starts_with($m[2], 'tuyen-dung') || JobPosting::where('slug', $m[2])->exists()) {
                return '/vi/careers';
            }

            return '/vi/blog';
        }

        return null;
    }
}
