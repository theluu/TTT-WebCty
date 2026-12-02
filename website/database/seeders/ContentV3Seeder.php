<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Setting;
use App\Support\TranslationBundle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Content revision v3 from docs/TTT_Website_SEO_Content_v3_REVISED.xlsx (client feedback):
 * shorter copy, confirmed company facts (2016, 300+, offices, languages), "Book a 30-Min Call"
 * as the primary CTA and "Get a Proposal" as the secondary, a short form and a partner section
 * on Home, a careers link on About, and revised FAQs.
 *
 * Unlike the other seeders it overwrites the copy it covers (EN + VI/JA/KO), once:
 * the run is recorded as setting content_version = 3. Run after TranslationSeeder.
 *
 *   php artisan db:seed --class=ContentV3Seeder
 */
class ContentV3Seeder extends Seeder
{
    private const DIR = __DIR__.'/data/content-v3';

    private const LOCALES = ['en', 'vi', 'ja', 'ko'];

    /** "At a glance" values per locale (configuration fields, so not part of the text bundles). */
    private const FACTS = [
        'en' => ['2016', 'Thuan Thanh Tech Co., Ltd.', 'Hanoi · Ho Chi Minh City · Bac Ninh', '300+', 'Worldwide', 'English, Japanese, Korean'],
        'vi' => ['2016', 'Thuan Thanh Tech Co., Ltd.', 'Hà Nội · TP. Hồ Chí Minh · Bắc Ninh', '300+', 'Khắp thế giới', 'Tiếng Anh, tiếng Nhật, tiếng Hàn'],
        'ja' => ['2016年', 'Thuan Thanh Tech Co., Ltd.', 'ハノイ・ホーチミン市・バクニン', '300名以上', '世界各国', '英語・日本語・韓国語'],
        'ko' => ['2016년', 'Thuan Thanh Tech Co., Ltd.', '하노이 · 호찌민시 · 박닌', '300명 이상', '전 세계', '영어, 일본어, 한국어'],
    ];

    public function run(): void
    {
        if ((int) Setting::get('content_version', 0) >= 3) {
            $this->command?->info('Content v3 already applied.');

            return;
        }

        DB::transaction(function () {
            $this->restructure();
            foreach (self::LOCALES as $locale) {
                $file = self::DIR."/{$locale}.json";
                if (File::exists($file)) {
                    $count = TranslationBundle::apply($locale, json_decode(File::get($file), true) ?: []);
                    $this->command?->info("content-v3/{$locale}.json: {$count} records updated");
                }
            }
            $this->companyFacts();

            foreach ([
                'phone' => ['contact', '(+84) 936 913 166'],
                'business_hours' => ['contact', '8:30 AM – 6:00 PM'],
                'booking_url' => ['contact', null],
                'content_version' => ['system', 3],
            ] as $key => [$group, $value]) {
                $setting = Setting::firstOrNew(['key' => $key], ['group' => $group]);
                if ($key !== 'booking_url' || ! $setting->exists) {
                    $setting->value = $value;
                }
                $setting->save();
            }
        });
    }

    private function restructure(): void
    {
        // Buttons: primary = Book a 30-Min Call (filled), secondary = Get a Proposal (outline).
        PageSection::whereIn('type', ['hero', 'cta'])->get()->each(function (PageSection $s) {
            $this->eachLocale($s, function (array $d) {
                if (! empty($d['secondary']['label'])) {
                    $d['primary']['target'] = 'booking';
                    $d['secondary']['target'] = 'contact#form';
                }

                return $d;
            });
        });

        $home = Page::firstWhere('key', 'home');
        if ($home) {
            $this->ensure($home, 'intro', ['theme' => 'gy', 'heading' => '', 'illustration' => '2', 'link' => ['label' => '', 'target' => 'contact#form']]);
            $this->ensure($home, 'quick_contact', ['theme' => 'wh', 'heading' => '']);
            $this->order($home, ['hero', 'tech_marquee', 'engagement_models', 'capabilities', 'industries', 'process', 'value_prop', 'intro', 'case_studies', 'featured_posts', 'quick_contact', 'cta']);
            $home->sections()->where('type', 'case_studies')->get()->each(fn ($s) => $this->eachLocale($s, fn ($d) => ['limit' => 6] + $d));
        }

        $about = Page::firstWhere('key', 'about');
        if ($about) {
            if ($about->sections()->where('type', 'intro')->count() < 2) {
                $this->create($about, 'intro', ['theme' => 'gy', 'heading' => '', 'illustration' => '4', 'link' => ['label' => '', 'target' => 'careers.index']]);
            }
            $this->order($about, ['hero', 'intro', 'process', 'values', 'company_glance', 'team', 'case_studies', 'offices', 'intro', 'cta']);
            $about->sections()->where('type', 'company_glance')->update(['is_active' => true]);
        }

        $careers = Page::firstWhere('key', 'careers');
        if ($careers) {
            $careers->sections()->where('type', 'job_facts')->get()->each(function (PageSection $s) {
                $this->eachLocale($s, fn ($d) => ['facts' => array_slice($d['facts'] ?? [], 0, 2)] + $d);
                $s->update(['is_active' => true]);
            });
        }
    }

    private function companyFacts(): void
    {
        $glance = Page::firstWhere('key', 'about')?->sections()->where('type', 'company_glance')->first();
        if (! $glance) {
            return;
        }
        foreach (self::FACTS as $locale => $values) {
            $data = $glance->getTranslation('data', $locale, false);
            if (! $data) {
                continue;
            }
            foreach ($values as $i => $value) {
                $data['facts'][$i]['value'] = $value;
            }
            $glance->setTranslation('data', $locale, $data);
        }
        $glance->save();
    }

    /** Apply $fn to the section data of every locale it has. */
    private function eachLocale(PageSection $s, callable $fn): void
    {
        foreach ($s->getTranslations('data') as $locale => $data) {
            if (is_array($data)) {
                $s->setTranslation('data', $locale, $fn($data));
            }
        }
        $s->save();
    }

    private function ensure(Page $page, string $type, array $data): void
    {
        if (! $page->sections()->where('type', $type)->exists()) {
            $this->create($page, $type, $data);
        }
    }

    private function create(Page $page, string $type, array $data): void
    {
        $page->sections()->create(['type' => $type, 'data' => ['en' => $data], 'sort_order' => 999, 'is_active' => true]);
    }

    /** Re-number sort_order following $types (repeated types keep their current relative order). */
    private function order(Page $page, array $types): void
    {
        $pool = $page->sections()->orderBy('sort_order')->orderBy('id')->get()->groupBy('type');
        $sort = 1;
        foreach ($types as $type) {
            $section = $pool->get($type)?->shift();
            $section?->update(['sort_order' => $sort++]);
        }
        $pool->flatten()->each(fn ($s) => $s->update(['sort_order' => $sort++]));
    }
}
