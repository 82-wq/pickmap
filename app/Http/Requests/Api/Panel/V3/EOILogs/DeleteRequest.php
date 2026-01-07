<?php

namespace App\Http\Requests\Api\Panel\V3\EOILogs;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeleteRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'id'      => $this->route('gap')
        ]);
    }

    public function rules()
    {

        return [
            'id' => 'required|integer|exists:eoi,id',
        ];

    }
}
