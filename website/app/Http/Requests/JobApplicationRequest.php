<?php

namespace App\Http\Requests;

use App\Models\JobPosting;
use Illuminate\Validation\Rule;

class JobApplicationRequest extends PublicFormRequest
{
    public const MAX_CV_KB = 5120;

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'job_id' => ['nullable', 'integer', Rule::in(JobPosting::visible()->pluck('id')->all())],
            'cv' => ['nullable', 'file', 'max:'.self::MAX_CV_KB, 'mimes:pdf,doc,docx', 'extensions:pdf,doc,docx'],
            'portfolio_url' => ['nullable', 'url:http,https', 'max:500'],
            'consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return ['consent.accepted' => __('Please add your name, a valid email and accept the Privacy Policy.')];
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        if ($this->input('job_id') === '') {
            $this->merge(['job_id' => null]);
        }
    }
}
