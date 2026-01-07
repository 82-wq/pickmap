<?php

namespace App\Http\Requests\Api\Application\V3\DependentCitizenship;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['user_id' => auth()->id()]);
    }

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id'              => 'required|exists:users,id',
            'country_id'           => 'required|exists:countries,id',
            'start_date'           => 'required|date',
            'end_date'             => 'required|date|after:start_date',
        ];
    }
}
