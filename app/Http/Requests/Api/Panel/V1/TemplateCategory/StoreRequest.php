<?php

namespace App\Http\Requests\Api\Panel\V1\TemplateCategory;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    public function rules()
    {
        return [
            'title' => "string|max:127",
            'visa_id' => "required|exists:visas,id",

        ];
    }
}
