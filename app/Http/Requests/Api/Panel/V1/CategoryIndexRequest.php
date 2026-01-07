<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CategoryConstant;
use Illuminate\Foundation\Http\FormRequest;

class CategoryIndexRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'category' => $this->route('category')
        ]);
    }

    public function rules()
    {
        return [
            'category'       => ['required', CategoryConstant::DOCUMENTS_FOR_VALIDATION],
            'visa_id'        => 'required_if:category,' . CategoryConstant::DOCUMENTS_VISA_KEY . '|exists:visas,id',
            'with_documents' => ['nullable', 'boolean']
        ];
    }
}
