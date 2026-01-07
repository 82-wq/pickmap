<?php

namespace App\Http\Requests\Api\Panel\V3\UserCitizenship;


use App\Constants\AddressConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(
            [
                'user_id' => $this->route('user'),
                'type' => 'citizenship',
                'status' => 'waiting'
            ]
        );
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'country_id' => 'required|numeric|exists:countries,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'status' => 'required|in:waiting',
            'type' => 'required|in:citizenship',
        ];

    }
}
