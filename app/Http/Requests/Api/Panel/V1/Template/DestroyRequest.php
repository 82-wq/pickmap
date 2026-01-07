<?php

namespace App\Http\Requests\Api\Panel\V1\Template;

use Illuminate\Foundation\Http\FormRequest;

class DestroyRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('template')]);
    }

    public function rules()
    {
        return ['id' => "required|string|exists:templates,id"];
    }
}
