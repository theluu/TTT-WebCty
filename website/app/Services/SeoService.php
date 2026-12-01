<?php

namespace App\Services;

use App\Models\Media;
use App\Models\Setting;
use App\Support\Locales;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Builds the "seo" Inertia prop: title, description, canonical, robots, hreflang, Open Graph and JSON-LD.
 *
 * Rules: a locale whose translation is not published shows English content, is noindex
 * and canonicalises to the English URL; hreflang lists only published locales (+ x-default = en).
 */
class SeoService
{
    /**
     * @param  Model  $model  any model using Publishable/Activatable + HasSeo
     * @param  callable(string $locale): string  $urlFor  URL of this resource in a locale
     * @param  array<string, mixed>  $overrides  title/description/image/og_type/jsonld fallbacks
     * @return array<string, mixed>
     */
    public function for(Model $model, callable $urlFor, array $overrides = []): array
    {
        $locale = app()->getLocale();
        $seo = method_exists($model, 'seo') ? $model->seo : null;

        $published = collect(Locales::enabled())->filter(fn ($l) => $model->isPublishedIn($l))->values();
        $isPublishedHere = $published->contains($locale);
        $noindex = ! $isPublishedHere || ($seo?->noindex ?? false);

        $title = $this->pick($seo?->getTranslation('title', $locale, false), $overrides['title'] ?? null, $seo?->getTranslation('title', 'en', false), Setting::get('seo_default_title', 'Thuan Thanh Tech'));
        $description = $this->pick($seo?->getTranslation('description', $locale, false), $overrides['description'] ?? null, $seo?->getTranslation('description', 'en', false), Setting::get('seo_default_description'));

        $canonical = $seo?->canonical_url ?: ($isPublishedHere ? $urlFor($locale) : $urlFor(Locales::default()));

        $hreflang = $published->map(fn ($l) => ['hreflang' => config("locales.supported.$l.hreflang"), 'href' => $urlFor($l)])->values()->all();
        if ($hreflang !== [] && $published->contains(Locales::default())) {
            $hreflang[] = ['hreflang' => 'x-default', 'href' => $urlFor(Locales::default())];
        }

        $image = $seo?->og_image_id ? Media::find($seo->og_image_id)?->url : ($overrides['image'] ?? null);

        return [
            'title' => $title,
            'description' => Str::limit(strip_tags((string) $description), 300),
            'canonical' => $canonical,
            'robots' => $noindex ? 'noindex,follow' : 'index,follow',
            'hreflang' => $noindex ? [] : $hreflang,
            'og_locale' => config("locales.supported.$locale.og"),
            'og_type' => $overrides['og_type'] ?? 'website',
            'image' => $image ? url($image) : null,
            'jsonld' => $overrides['jsonld'] ?? null,
        ];
    }

    private function pick(?string ...$values): ?string
    {
        foreach ($values as $v) {
            if (filled($v)) {
                return $v;
            }
        }

        return null;
    }
}
