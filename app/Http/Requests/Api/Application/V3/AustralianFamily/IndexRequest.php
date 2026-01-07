<?php

namespace App\Http\Requests\Api\Application\V3\AustralianFamily;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
    }

    public function rules()
    {
        return [
            'user_id'      => 'required|numeric|exists:users,id',
        ];
    }
}
