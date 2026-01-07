<?php

namespace App\Http\Requests\Api\Application\V3\AustralianFamily;

use App\Constants\AustralianFamilyConstant;
use App\Constants\CountryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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
            'user_id'          => 'required|numeric|exists:users,id',
            'relation'         => ['required', AustralianFamilyConstant::RELATIONS_FOR_VALIDATION],
            'first_name'       => 'required|max:191',
            'last_name'        => 'required|max:191',
            'birth_date'       => 'required|date|date_format:Y-m-d',
            'birth_country_id' => 'required|exists:countries,id',
            'birth_state_id'   => [
                'required',
                Rule::exists('states', 'id')->where('country_id', $this->get('birth_country_id'))
            ],
            'birth_city_id'    => [
                'required',
                Rule::exists('cities', 'id')->where('state_id', $this->get('birth_state_id'))
            ],
            'state_id'         => [
                'required',
                Rule::exists('states', 'id')->where('country_id', CountryConstant::AUSTRALIA_COUNTRY_ID)
            ],
            'city_id'          => ['required', Rule::exists('cities', 'id')->where('state_id', $this->get('state_id'))],
            'address'          => 'required|max:500',
            'phone'            => 'required|max:20',
            'email'            => 'required|email|max:191',

            'employed'         => 'required|in:employed,unemployed',
            'job_postal_code'  => 'required_if:employed,employed',
            'job_state_id'     => 'required_if:employed,employed',
            'job_city_id'      => 'required_if:employed,employed',
            'postal_code'      => 'nullable'            
        ];
    }
}
