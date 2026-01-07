<?php

namespace App\Http\Requests\Api\Panel\V1\Address;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
        ]);
    }

    public function rules()
    {
        return [
            'user_id' => 'nullable|numeric|exists:users,id',
            'page' => 'nullable|numeric',
        ];
    }
}
