<?php

namespace App\Http\Requests\Api\Application\V3\LanguageCertificate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        // set language id
        $this->merge(['id' => $this->route('language_certificate')]);
    }

    public function rules()
    {
        return [
            'id' => ['required', Rule::exists('language_certificates', 'id')->where('user_id', $this->user_id)],
        ];
    }
}
