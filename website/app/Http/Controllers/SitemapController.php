<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Support\ContentCache;
use App\Support\Locales;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;

/** sitemap.xml with xhtml:link alternates; only locales whose translation is published. */
class SitemapController extends Controller
{
    /** Page key => route name. */
    private const PAGES = [
        'home' => 'home', 'services' => 'services.index', 'about' => 'about', 'careers' => 'careers.index',
        'blog' => 'blog.index', 'contact' => 'contact', 'privacy' => 'privacy',
    ];

    public function __invoke(): Response
    {
        $xml = ContentCache::remember('sitemap', fn () => $this->build());

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    private function build(): string
    {
        $entries = [];

        foreach (Page::visible()->get() as $page) {
            if ($route = self::PAGES[$page->key] ?? null) {
                $entries[] = [$page, fn ($l) => route($route, ['locale' => $l])];
            }
        }
        foreach ([[Service::class, 'services.show'], [Product::class, 'products.show'], [Post::class, 'blog.show'], [JobPosting::class, 'careers.show']] as [$model, $route]) {
            foreach ($model::visible()->get() as $record) {
                $entries[] = [$record, fn ($l) => route($route, ['locale' => $l, 'slug' => $record->slug])];
            }
        }

        $out = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach ($entries as [$record, $urlFor]) {
            /** @var Model $record */
            $locales = array_values(array_filter(Locales::enabled(), fn ($l) => $record->isPublishedIn($l)));
            foreach ($locales as $locale) {
                $out .= "  <url>\n    <loc>".e($urlFor($locale))."</loc>\n";
                $out .= '    <lastmod>'.$record->updated_at?->toAtomString()."</lastmod>\n";
                if (count($locales) > 1) {
                    foreach ($locales as $alt) {
                        $out .= '    <xhtml:link rel="alternate" hreflang="'.config("locales.supported.$alt.hreflang").'" href="'.e($urlFor($alt)).'"/>'."\n";
                    }
                    if (in_array(Locales::default(), $locales, true)) {
                        $out .= '    <xhtml:link rel="alternate" hreflang="x-default" href="'.e($urlFor(Locales::default())).'"/>'."\n";
                    }
                }
                $out .= "  </url>\n";
            }
        }

        return $out.'</urlset>'."\n";
    }
}
