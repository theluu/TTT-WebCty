<?php

namespace App\Support;

use App\Models\Setting;

/** Recipients of form notifications: Admin > Settings first, .env as fallback. */
class Notify
{
    public static function sales(): ?string
    {
        return Setting::get('notify_sales_email') ?: config('services.notify.sales');
    }

    public static function hr(): ?string
    {
        return Setting::get('notify_hr_email') ?: config('services.notify.hr');
    }
}
