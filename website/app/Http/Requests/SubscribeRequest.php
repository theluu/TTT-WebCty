<?php

namespace App\Http\Requests;

class SubscribeRequest extends PublicFormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['email' => ['required', 'string', 'email:rfc', 'max:190']];
    }
}
