<?php

namespace App\Models\Concerns;

use App\Support\Html;

/**
 * Cleans rich-text attributes (every locale) before saving.
 * Declare: protected array $sanitize = ['body'];
 */
trait SanitizesHtml
{
    public static function bootSanitizesHtml(): void
    {
        static::saving(function ($model) {
            foreach ($model->sanitize ?? [] as $attribute) {
                if (! $model->isDirty($attribute)) {
                    continue;
                }
                if (method_exists($model, 'isTranslatableAttribute') && $model->isTranslatableAttribute($attribute)) {
                    $clean = array_map(fn ($html) => is_string($html) ? Html::clean($html) : $html, $model->getTranslations($attribute));
                    $model->setTranslations($attribute, $clean);
                } elseif (is_string($model->{$attribute})) {
                    $model->{$attribute} = Html::clean($model->{$attribute});
                }
            }
        });
    }
}
