<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base for public forms: honeypot ("website" must stay empty) and a time trap
 * (humans need more than 2 seconds between rendering and submitting).
 * Spam is not rejected with an error, so bots get no signal; controllers just skip saving.
 */
abstract class PublicFormRequest extends FormRequest
{
    public const MIN_ELAPSED_MS = 2000;

    public function authorize(): bool
    {
        return true;
    }

    public function isSpam(): bool
    {
        return filled($this->input('website'))
            || (int) $this->input('elapsed_ms', 0) < self::MIN_ELAPSED_MS;
    }

    /** Validation is skipped for spam so bots learn nothing from error messages. */
    protected function getValidatorInstance(): \Illuminate\Contracts\Validation\Validator
    {
        if ($this->isSpam()) {
            return \Illuminate\Support\Facades\Validator::make([], []);
        }

        return parent::getValidatorInstance();
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }
}
