<?php

namespace App\Http\Requests\Api\Panel\V1\Template;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!is_array($this->get('tags'))) {
            $this->merge(['tags' => json_decode($this->get('tags'))]);
        }
    }

    public function rules()
    {
        return [
            'category_id'   => "required|exists:template_categories,id",
            'title'         => "string|max:250",
            'tags'          => "array",
            'template_file' => "required|file|mimes:pdf,doc,docx,xlsx,xls,xml,csv"
        ];
    }
}
