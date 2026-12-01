<?php

namespace App\Http\Requests;

use App\Models\Service;
use App\Models\Technology;
use Illuminate\Validation\Rule;

class ContactLeadRequest extends PublicFormRequest
{
    public const TEAM_SIZES = ['1-2', '3-5', '6+', 'not_sure'];

    public const TIMELINES = ['asap', '1-3_months', 'planning'];

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'service_interest' => ['nullable', 'string', Rule::in([...Service::visible()->pluck('slug')->all(), 'not_sure'])],
            'technologies' => ['nullable', 'array', 'max:20'],
            'technologies.*' => ['string', Rule::in(Technology::visible()->pluck('slug')->all())],
            'message' => ['nullable', 'string', 'max:5000'],
            'company' => ['nullable', 'string', 'max:150'],
            'country' => ['nullable', 'string', 'max:100'],
            'team_size' => ['nullable', Rule::in(self::TEAM_SIZES)],
            'timeline' => ['nullable', Rule::in(self::TIMELINES)],
            'consent' => ['accepted'],
            'source_page' => ['nullable', 'string', 'max:500'],
            'utm' => ['nullable', 'array', 'max:5'],
            'utm.*' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return ['consent.accepted' => __('Please add your name, a valid work email and accept the Privacy Policy.')];
    }
}
