<?php

namespace App\Support;

use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Market;
use App\Models\Menu;
use App\Models\Office;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SeoMetadata;
use App\Models\Service;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * Exports translatable content as flat "stable key => text" maps and applies translated maps back.
 * Keys use slugs/page keys (not database ids) so a bundle made locally can be applied in production.
 *
 *  section:{page}:{type}:{n}:{dot.path} · {model}:{slug}:{field}[.{index}] · faq:{group}:{hash}:{field}
 *  menu:{menu}:{n}:label · seo:{model}:{slug}:{field} · page:{key}:title
 */
class TranslationBundle
{
    /** Section data keys that are configuration, not copy. */
    private const NON_TEXT = ['theme', 'target', 'variant', 'group', 'illustration', 'command', 'highlight', 'limit', 'value'];

    private const MODELS = [
        'service' => [Service::class, ['title', 'short_title', 'tagline', 'summary', 'excerpt', 'best_for', 'discuss', 'body', 'highlights', 'visual_label']],
        'product' => [Product::class, ['title', 'tagline', 'excerpt', 'built_for', 'body', 'highlights', 'tags', 'visual_label']],
        'technology' => [Technology::class, ['name', 'description']],
        'industry' => [Industry::class, ['name', 'description']],
        'case_study' => [CaseStudy::class, ['title', 'summary', 'body', 'tags']],
        'category' => [Category::class, ['name']],
        'market' => [Market::class, ['name']],
        'post' => [Post::class, ['title', 'excerpt', 'body']],
    ];

    /** Fields containing HTML (translators must keep tags/attributes). */
    public static function isHtml(string $key): bool
    {
        return (bool) preg_match('/:(body|html)$|\.html$/', $key);
    }

    /**
     * @param  string  $scope  site|posts
     * @return array<string, string> missing translations: key => source text
     */
    public static function export(string $target, string $scope = 'site'): array
    {
        $out = [];

        if ($scope === 'posts') {
            foreach (Post::visible()->get() as $post) {
                $source = in_array('vi', $post->published_locales ?? [], true) && ! $post->getTranslation('title', 'en', false) ? 'vi' : 'en';
                if ($source === $target) {
                    continue;
                }
                self::exportModel($out, 'post', $post, ['title', 'excerpt', 'body'], $source, $target);
            }

            return $out;
        }

        foreach (Page::with('sections')->get() as $page) {
            self::add($out, "page:{$page->key}:title", $page->getTranslation('title', 'en', false), $page->getTranslation('title', $target, false));
            $seen = [];
            foreach ($page->sections as $s) {
                $n = $seen[$s->type] = ($seen[$s->type] ?? -1) + 1;
                $en = $s->getTranslation('data', 'en', false) ?: [];
                $tr = $s->getTranslation('data', $target, false) ?: [];
                foreach (Arr::dot($en) as $path => $text) {
                    if (! self::isCopy($s->type, $path, $text)) {
                        continue;
                    }
                    self::add($out, "section:{$page->key}:{$s->type}:{$n}:{$path}", $text, Arr::get($tr, $path));
                }
            }
        }
        foreach (self::MODELS as $prefix => [$class, $fields]) {
            if ($prefix === 'post') {
                continue;
            }
            foreach ($class::all() as $m) {
                self::exportModel($out, $prefix, $m, $fields, 'en', $target);
            }
        }
        foreach (Faq::all() as $f) {
            $h = self::hash($f->getTranslation('question', 'en', false));
            self::add($out, "faq:{$f->group}:{$h}:question", $f->getTranslation('question', 'en', false), $f->getTranslation('question', $target, false));
            self::add($out, "faq:{$f->group}:{$h}:answer", $f->getTranslation('answer', 'en', false), $f->getTranslation('answer', $target, false));
        }
        foreach (Office::all() as $o) {
            foreach (['name', 'address', 'description'] as $field) {
                self::add($out, "office:{$o->city}:{$field}", $o->getTranslation($field, 'en', false), $o->getTranslation($field, $target, false));
            }
        }
        foreach (Menu::with('items')->get() as $menu) {
            foreach ($menu->items as $i => $item) {
                self::add($out, "menu:{$menu->key}:{$i}:label", $item->getTranslation('label', 'en', false), $item->getTranslation('label', $target, false));
            }
        }
        foreach (SeoMetadata::with('seoable')->get() as $seo) {
            $id = self::seoableId($seo);
            if ($id) {
                foreach (['title', 'description'] as $field) {
                    self::add($out, "seo:{$id}:{$field}", $seo->getTranslation($field, 'en', false), $seo->getTranslation($field, $target, false));
                }
            }
        }

        return $out;
    }

    /**
     * Apply translated texts and mark the locale as approved on every touched record.
     *
     * @param  array<string, string>  $texts
     * @return int number of records updated
     */
    public static function apply(string $locale, array $texts): int
    {
        $touched = [];
        $sectionData = [];

        foreach ($texts as $key => $text) {
            if (! is_string($text) || $text === '') {
                continue;
            }
            $text = self::isHtml($key) ? Html::clean($text) : trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $parts = explode(':', $key);

            switch ($parts[0]) {
                case 'section':
                    [, $pageKey, $type, $n, $path] = $parts + [4 => ''];
                    $sectionData["$pageKey|$type|$n"][$path] = $text;
                    break;
                case 'page':
                    if ($page = $touched['page:'.$parts[1]] ?? Page::firstWhere('key', $parts[1])) {
                        $page->setTranslation('title', $locale, $text);
                        $touched['page:'.$parts[1]] = $page;
                    }
                    break;
                case 'faq':
                    [, $group, $hash, $field] = $parts;
                    $faq = $touched["faq:$group:$hash"] ?? Faq::where('group', $group)->get()->first(fn ($f) => self::hash($f->getTranslation('question', 'en', false)) === $hash);
                    if ($faq) {
                        $faq->setTranslation($field, $locale, $text);
                        $touched["faq:$group:$hash"] = $faq;
                    }
                    break;
                case 'office':
                    if ($o = $touched['office:'.$parts[1]] ?? Office::firstWhere('city', $parts[1])) {
                        $o->setTranslation($parts[2], $locale, $text);
                        $touched['office:'.$parts[1]] = $o;
                    }
                    break;
                case 'menu':
                    $item = $touched["menu:{$parts[1]}:{$parts[2]}"] ?? Menu::with('items')->firstWhere('key', $parts[1])?->items[(int) $parts[2]] ?? null;
                    if ($item) {
                        $item->setTranslation('label', $locale, $text);
                        $touched["menu:{$parts[1]}:{$parts[2]}"] = $item;
                    }
                    break;
                case 'seo':
                    if ($seo = $touched["seo:{$parts[1]}:{$parts[2]}"] ?? self::findSeo($parts[1], $parts[2])) {
                        $seo->setTranslation($parts[3], $locale, $text);
                        $touched["seo:{$parts[1]}:{$parts[2]}"] = $seo;
                    }
                    break;
                default:
                    if (! isset(self::MODELS[$parts[0]])) {
                        break;
                    }
                    $cacheKey = $parts[0].':'.$parts[1];
                    $m = $touched[$cacheKey] ?? self::MODELS[$parts[0]][0]::firstWhere('slug', $parts[1]);
                    if (! $m) {
                        break;
                    }
                    [$field, $index] = array_pad(explode('.', $parts[2], 2), 2, null);
                    if ($index !== null) {
                        $list = $m->getTranslation($field, $locale, false) ?: ($m->getTranslation($field, 'en', false) ?: $m->getTranslation($field, 'vi', false) ?: []);
                        $list[(int) $index] = $text;
                        ksort($list);
                        $m->setTranslation($field, $locale, array_values($list));
                    } else {
                        $m->setTranslation($field, $locale, $text);
                    }
                    $touched[$cacheKey] = $m;
            }
        }

        foreach ($sectionData as $id => $paths) {
            [$pageKey, $type, $n] = explode('|', $id);
            $page = $touched['page:'.$pageKey] ?? Page::firstWhere('key', $pageKey);
            $section = $page?->sections->where('type', $type)->values()->get((int) $n);
            if (! $section) {
                continue;
            }
            $data = $section->getTranslation('data', $locale, false) ?: ($section->getTranslation('data', 'en', false) ?: []);
            foreach ($paths as $path => $text) {
                Arr::set($data, $path, $text);
            }
            $section->setTranslation('data', $locale, $data);
            $touched["section:{$section->id}"] = $section;
            $touched['page:'.$pageKey] = $page;
        }

        foreach ($touched as $model) {
            if (array_key_exists('published_locales', $model->getAttributes()) || in_array('published_locales', $model->getFillable(), true)) {
                $model->published_locales = array_values(array_unique([...($model->published_locales ?: ['en']), $locale]));
            }
            $model->save();
        }

        return count($touched);
    }

    private static function exportModel(array &$out, string $prefix, Model $m, array $fields, string $source, string $target): void
    {
        foreach ($fields as $field) {
            $src = $m->getTranslation($field, $source, false);
            $dst = $m->getTranslation($field, $target, false);
            if (is_array($src)) {
                foreach (array_values($src) as $i => $text) {
                    self::add($out, "{$prefix}:{$m->slug}:{$field}.{$i}", $text, is_array($dst) ? ($dst[$i] ?? null) : null);
                }
            } else {
                self::add($out, "{$prefix}:{$m->slug}:{$field}", $src, $dst);
            }
        }
    }

    private static function add(array &$out, string $key, mixed $source, mixed $existing): void
    {
        if (is_string($source) && trim($source) !== '' && blank($existing)) {
            $out[$key] = $source;
        }
    }

    private static function isCopy(string $type, string $path, mixed $text): bool
    {
        if (! is_string($text) || trim($text) === '') {
            return false;
        }
        if ($type === 'tech_marquee') {
            return false; // technology names
        }
        $leaf = last(explode('.', $path));

        return ! in_array($leaf, self::NON_TEXT, true) && ! in_array(explode('.', $path)[0], self::NON_TEXT, true);
    }

    private static function hash(?string $text): string
    {
        return substr(sha1((string) $text), 0, 10);
    }

    private static function seoableId(SeoMetadata $seo): ?string
    {
        $m = $seo->seoable;

        return match (true) {
            $m instanceof Page => 'page:'.$m->key,
            $m !== null && isset($m->slug) => class_basename($m).':'.$m->slug,
            default => null,
        };
    }

    private static function findSeo(string $type, string $id): ?SeoMetadata
    {
        $model = $type === 'page' ? Page::firstWhere('key', $id) : (('App\\Models\\'.$type)::firstWhere('slug', $id));

        return $model?->seo;
    }
}
