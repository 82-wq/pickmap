<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\AustralianFamilyConstant;
use App\Constants\CountryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AustralianFamilyUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
            'id'      => $this->route('australian_family'),
        ]);
    }

    public function rules()
    {

        return [
            'user_id'          => 'required|numeric|exists:users,id',
            'id'               => [
                'required',
                Rule::exists('australian_families', 'id')->where('user_id', $this->get('user_id'))
            ],
            'relation'         => ['required', AustralianFamilyConstant::RELATIONS_FOR_VALIDATION],
            'first_name'       => 'nullable|max:191',
            'last_name'        => 'nullable|max:191',
            'birth_date'       => 'nullable|date',
            'birth_country_id' => 'nullable|exists:countries,id',
            'birth_state_id'   => 'nullable|exists:states,id',
            'birth_city_id'    => 'nullable|exists:cities,id',
            'state_id'         => 'nullable|exists:states,id',
            'city_id'          => 'nullable|exists:cities,id',
            'address'          => 'nullable|max:500',
            'phone'            => 'nullable|max:20',
            'email'            => 'nullable|email|max:191'
        ];


        /////////////// Dont remove below validation
        ///
//        return [
//            'user_id'          => 'required|numeric|exists:users,id',
//            'id'               => [
//                'required',
//                Rule::exists('australian_families', 'id')->where('user_id', $this->get('user_id'))
//            ],
//            'relation'         => ['required', AustralianFamilyConstant::RELATIONS_FOR_VALIDATION],
//            'first_name'       => 'required|max:191',
//            'last_name'        => 'required|max:191',
//            'birth_date'       => 'required|date',
//            'birth_country_id' => 'required|exists:countries,id',
//            'birth_state_id'   => [
//                'required',
//                Rule::exists('states', 'id')->where('country_id', $this->get('birth_country_id'))
//            ],
//            'birth_city_id'    => [
//                'required',
//                Rule::exists('cities', 'id')->where('state_id', $this->get('birth_state_id'))
//            ],
//            'state_id'         => [
//                'required',
//                Rule::exists('states', 'id')->where('country_id', CountryConstant::AUSTRALIA_COUNTRY_ID)
//            ],
//            'city_id'          => ['required', Rule::exists('cities', 'id')->where('state_id', $this->get('state_id'))],
//            'address'          => 'required|max:500',
//            'phone'            => 'required|max:20',
//            'email'            => 'required|email|max:191'
//        ];
    }
}
