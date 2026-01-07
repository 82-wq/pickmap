<?php

namespace App\Http\Requests\Api\Panel\V1\Address;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    public function authorize()
    {
        return TRUE;
    }

    public function rules()
    {
        return [
            'user_id' => 'required|exists:users,id',
            'country_id' => 'required|numeric|exists:countries,id',
            'state_id' => 'required|numeric|exists:states,id',
            'city_id' => 'required|numeric|exists:cities,id',
            'from_date' => 'nullable',
            'to_date' => 'nullable',
            'address' => 'nullable|string',
            'zip_code' => 'nullable|string',
            'status' => 'nullable|in:waiting,accepted,notAccepted',
            'note' => 'nullable|string',
            'is_until_now' => 'nullable|int',
        ];
    }
}
