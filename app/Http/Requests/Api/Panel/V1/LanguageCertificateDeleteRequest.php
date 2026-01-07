<?php

namespace App\Http\Requests\Api\Panel\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LanguageCertificateDeleteRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'id'      => $this->route('language_certificate'),
        ]);
    }

    public function rules()
    {
        return [
            'id' => ['required', Rule::exists('language_certificates', 'id')->where('user_id', $this->user_id)],
        ];
    }
}
