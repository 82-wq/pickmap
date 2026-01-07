<?php

namespace App\Http\Requests\Api\Panel\V3\UserAddress;


use App\Constants\AddressConstant;
use App\Http\Requests\BaseRequest;

class UpdateRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $this->merge(
            [
                'id' => (int) $this->route('address'),
                'user_id' => (int) $this->route('user'),
            ]
        );
    }

    public function rules()
    {
        return [
            'id' => 'required|numeric|exists:addresses,id',
            'user_id' => 'required|numeric|exists:users,id',
            'country_id' => 'required|numeric|exists:countries,id',
            'state_id' => 'required|numeric|exists:states,id',
            'city_id' => 'required|numeric|exists:cities,id',
            'status' => 'nullable|in:' . implode(',', AddressConstant::Status),
            'address' => 'required|string|max:500',
            'from_date' => 'required|string|max:10',
            'to_date' => 'nullable|string|max:10',
            'zip_code' => 'required|string|max:50',
            'note' => 'nullable|string|max:500',
            'is_until_now' => 'nullable',
        ];
    }
}
