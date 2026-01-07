<?php

namespace App\Http\Requests\Api\Application\V3\Dependent;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['user_id' => auth()->id()]);
    }

    public function authorize()
    {
        return TRUE;
    }

    public function rules()
    {
        $relatives = 'father,mother,sister,brother,step_father,mother_in_law,half_sister,half_brother';
        return [
            'user_id'               => 'required|exists:users,id',
            'relative'              => 'required|in:'.$relatives,
            'first_name'            => 'required|min:3',
            'last_name'             => 'required|min:3',
            'passport_number'       => 'nullable|string',
            'is_alive'              => 'required|in:0,1',
            'date_of_birth'         => 'required|date',
            'date_of_death'         => 'required_if:is_alive,==,0|date|after:date_of_birth',
            'country_of_birth'      => 'nullable',
            'state_of_birth'        => 'nullable',
            'city_of_birth'         => 'nullable',
            'country_of_residence'  => 'nullable',
            'state_of_residence'    => 'nullable',
            'city_of_residence'     => 'nullable',
            'residence_address'     => 'nullable',
            'phone_number'          => 'nullable|max:12',
            'email'                 => 'nullable|email',
        ];
    }
}
