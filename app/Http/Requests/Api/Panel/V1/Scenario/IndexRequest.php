<?php

namespace App\Http\Requests\Api\Panel\V1\Scenario;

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
            'user_id' => 'required|numeric|exists:users,id',
        ];
    }
}
