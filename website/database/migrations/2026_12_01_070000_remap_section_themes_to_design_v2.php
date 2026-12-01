<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Design V2 replaced the dark themes (dk, dk2, bl, rd) with a light palette (wh, gy, nv).
 * Remap stored section themes so existing content keeps a valid background.
 */
return new class extends Migration
{
    private const MAP = ['dk' => 'nv', 'dk2' => 'gy', 'bl' => 'nv', 'rd' => 'nv'];

    public function up(): void
    {
        DB::table('page_sections')->orderBy('id')->each(function ($row) {
            $data = json_decode($row->data ?? 'null', true);
            if (! is_array($data)) {
                return;
            }
            $changed = false;
            foreach ($data as $locale => $values) {
                if (is_array($values) && isset($values['theme'], self::MAP[$values['theme']])) {
                    $data[$locale]['theme'] = self::MAP[$values['theme']];
                    $changed = true;
                }
            }
            if ($changed) {
                DB::table('page_sections')->where('id', $row->id)->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE)]);
            }
        });
    }

    public function down(): void
    {
        // Not reversible: the old dark themes no longer exist in the stylesheet.
    }
};
