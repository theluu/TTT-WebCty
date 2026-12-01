<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $i = 0;
        foreach (config('locales.supported') as $code => $l) {
            Language::firstOrCreate(['code' => $code], [
                'name' => $l['name'],
                'native_name' => $l['native'],
                'is_enabled' => true,
                'sort_order' => ++$i,
            ]);
        }
    }
}
