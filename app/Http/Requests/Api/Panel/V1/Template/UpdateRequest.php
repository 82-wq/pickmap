<?php

namespace App\Http\Requests\Api\Panel\V1\Template;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('template'),]);

        if (!is_array($this->get('tags'))) {
            $this->merge(['tags' => json_decode($this->get('tags'))]);
        }
    }

    public function rules()
    {
        return [
            'id'            => "required|string|exists:templates,id",
            'category_id'   => "required|exists:template_categories,id",
            'title'         => "string|max:250",
            'tags'          => "array",
            'template_file' => "nullable|file|mimes:pdf,doc,docx,xlsx,xls,xml,csv",
        ];
    }
}
