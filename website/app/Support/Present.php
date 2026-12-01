<?php

namespace App\Support;

use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\JobPosting;
use App\Models\Media;
use App\Models\Office;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Model;

/** Maps models to the plain arrays the Vue components consume (current app locale). */
class Present
{
    /**
     * Show a record's English text when its translation for the current locale is not approved
     * (published_locales), even if draft text exists in that locale.
     */
    public static function localize(Model $model): Model
    {
        if (method_exists($model, 'isPublishedIn') && method_exists($model, 'setLocale')
            && ! $model->isPublishedIn(app()->getLocale())) {
            $model->setLocale(Locales::default());
        }

        return $model;
    }

    public static function image(?Media $media): ?array
    {
        return $media?->toImage();
    }

    public static function service(Service $s): array
    {
        self::localize($s);
        return [
            'slug' => $s->slug,
            'title' => $s->title,
            'short_title' => $s->short_title ?: $s->title,
            'tagline' => $s->tagline,
            'summary' => $s->summary,
            'excerpt' => $s->excerpt,
            'best_for' => $s->best_for,
            'discuss' => $s->discuss,
            'visual' => $s->visual,
            'visual_label' => $s->visual_label,
            'color' => $s->color,
            'url' => route('services.show', ['slug' => $s->slug]),
        ];
    }

    public static function product(Product $p): array
    {
        self::localize($p);
        return [
            'slug' => $p->slug,
            'anchor' => $p->anchor,
            'title' => $p->title,
            'tagline' => $p->tagline,
            'excerpt' => $p->excerpt,
            'built_for' => $p->built_for,
            'highlights' => array_values((array) $p->highlights),
            'tags' => array_values((array) $p->tags),
            'visual' => $p->visual,
            'visual_label' => $p->visual_label,
            'url' => route('products.show', ['slug' => $p->slug]),
        ];
    }

    public static function technology(Technology $t): array
    {
        self::localize($t);
        return [
            'slug' => $t->slug,
            'name' => $t->name,
            'description' => $t->description,
            'logos' => array_values($t->logos ?? []),
            'color' => $t->color,
        ];
    }

    public static function industry(Industry $i, int $index): array
    {
        self::localize($i);
        return [
            'slug' => $i->slug,
            'name' => $i->name,
            'description' => $i->description,
            'number' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
        ];
    }

    public static function caseStudy(CaseStudy $c): array
    {
        self::localize($c);
        return [
            'slug' => $c->slug,
            'title' => $c->title,
            'client' => $c->client_name,
            'summary' => $c->summary,
            'tags' => array_values((array) $c->tags),
            'image' => self::image($c->image),
            'cover' => $c->id % 5,
        ];
    }

    public static function post(Post $p): array
    {
        self::localize($p);
        return [
            'slug' => $p->slug,
            'title' => $p->title,
            'excerpt' => $p->excerpt,
            'category' => $p->category ? ['slug' => $p->category->slug, 'name' => $p->category->getTranslation('name', app()->getLocale())] : null,
            'markets' => $p->markets->map(fn ($m) => ['slug' => $m->slug, 'name' => $m->getTranslation('name', app()->getLocale())])->values()->all(),
            'image' => self::image($p->cover),
            'cover' => $p->id % 5,
            'published_at' => $p->published_at?->toIso8601String(),
            'date' => $p->published_at?->translatedFormat('j M Y'),
            'reading_minutes' => $p->reading_minutes,
            'url' => route('blog.show', ['slug' => $p->slug]),
        ];
    }

    public static function job(JobPosting $j): array
    {
        self::localize($j);
        return [
            'id' => $j->id,
            'slug' => $j->slug,
            'title' => $j->title,
            'summary' => $j->summary,
            'department' => $j->department,
            'location' => $j->location,
            'employment_type' => $j->employment_type,
            'work_mode' => $j->work_mode,
            'closes_at' => $j->closes_at?->toDateString(),
            'url' => route('careers.show', ['slug' => $j->slug]),
        ];
    }

    public static function teamMember(TeamMember $m): array
    {
        self::localize($m);
        return [
            'name' => $m->name,
            'role' => $m->role,
            'bio' => $m->bio,
            'linkedin' => $m->linkedin_url,
            'photo' => self::image($m->photo),
        ];
    }

    public static function office(Office $o): array
    {
        self::localize($o);
        return ['name' => $o->name, 'city' => $o->city, 'address' => $o->address, 'description' => $o->description, 'phone' => $o->phone, 'email' => $o->email, 'map_url' => $o->map_url];
    }

    public static function faq(Faq $f): array
    {
        self::localize($f);
        return ['question' => $f->question, 'answer' => $f->answer];
    }
}
