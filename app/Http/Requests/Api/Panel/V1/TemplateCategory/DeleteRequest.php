<?php

namespace App\Http\Requests\Api\Panel\V1\TemplateCategory;

use Illuminate\Foundation\Http\FormRequest;

class DeleteRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('template_category')]);
    }

    public function rules()
    {
        return ['id' => "required|exists:template_categories,id"];
    }
}
