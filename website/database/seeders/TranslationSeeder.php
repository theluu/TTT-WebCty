<?php

namespace Database\Seeders;

use App\Support\TranslationBundle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Applies translation bundles from database/seeders/data/translations/{site|posts}-{locale}.json
 * (produced with app:translations:export and translated). Only fills texts that are still empty,
 * so edits made in the admin are never overwritten. Run after LegacyContentSeeder:
 *
 *   php artisan db:seed --class=TranslationSeeder
 */
class TranslationSeeder extends Seeder
{
    public function run(): void
    {
        foreach (File::glob(__DIR__.'/data/translations/*.json') as $file) {
            if (! preg_match('/(site|posts)-([a-z]{2})\.json$/', $file, $m)) {
                continue;
            }
            $locale = $m[2];
            $missing = TranslationBundle::export($locale, $m[1]);
            $texts = array_intersect_key(json_decode(File::get($file), true) ?: [], $missing);
            $count = TranslationBundle::apply($locale, $texts);
            $this->command?->info(basename($file).": {$count} records updated");
        }
    }
}
