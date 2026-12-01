<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Initial content taken verbatim from Design/*.html.
 * Seeders never overwrite existing rows (safe to re-run in production).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            LanguageSeeder::class,
            SettingSeeder::class,
            CatalogueSeeder::class,
            BlogSeeder::class,
            PageSeeder::class,
            MenuSeeder::class,
        ]);
    }
}
