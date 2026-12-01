<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $values = [
            ['email', 'contact', 'contact@thuanthanhtech.com'],
            ['phone', 'contact', '(024) 22 134 777'],
            ['linkedin_url', 'contact', 'https://www.linkedin.com/in/thuanthanhtech/'],
            ['legal_name', 'company', 'Thuan Thanh Tech Co., Ltd.'],
            // Not confirmed in the design ([CONFIRM HOURS AND TIME ZONE]) — left empty, hidden on the site.
            ['business_hours', 'contact', null],
            ['address', 'company', null],
            ['notify_sales_email', 'notifications', env('NOTIFY_SALES_EMAIL')],
            ['notify_hr_email', 'notifications', env('NOTIFY_HR_EMAIL')],
            ['seo_default_title', 'seo', 'Thuan Thanh Tech'],
            ['seo_default_description', 'seo', 'Thuan Thanh Tech — software development and IT outsourcing partner in Vietnam.'],
        ];

        foreach ($values as [$key, $group, $value]) {
            Setting::firstOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
        }
    }
}
