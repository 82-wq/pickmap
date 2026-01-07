<?php

namespace App\Http\Requests\Api\Panel\V3\UserAddress;


use App\Constants\AddressConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(
            [
                'user_id' => $this->route('user'),
            ]
        );
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'country_id' => 'required|numeric|exists:countries,id',
            'state_id' => 'required|numeric|exists:states,id',
            'city_id' => 'required|numeric|exists:cities,id',
            'status' => 'required|in:' . implode(',', AddressConstant::Status),
            'address' => 'required|string|max:500',
            'from_date' => 'required|string|max:10',
            'to_date' => 'required_if:is_until_now,0|string|max:10',
            'zip_code' => 'required|string|max:50',
            'note' => 'nullable|string|max:500',
            'is_until_now' => 'nullable',
        ];

    }
}
