<?php

namespace App\Http\Requests\Api\Application\V3\Education;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
        ];
    }
}
