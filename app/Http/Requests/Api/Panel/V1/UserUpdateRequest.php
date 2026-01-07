<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CountryConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use App\Constants\UserConstant;
use App\Rules\NationalCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{


    public function rules()
    {
        $user_id = $this->route('user')->id;
        $country_id = $this->get('country_id');
        $state_id = $this->get('state_id');
        $military_state_id = $this->get('military_state_id');

        return [
            'first_name'                    => 'sometimes|required|max:191',
            'last_name'                     => 'sometimes|required|max:191',
            'en_first_name'                 => 'nullable|max:255|regex:/^[a-zA-Z ]+$/m',
            'en_last_name'                  => 'nullable|max:255|regex:/^[a-zA-Z ]+$/m',
            'gender'                        => 'sometimes|required|in:male,female',
            'birth_date'                    => 'nullable|date|after_or_equal:1900-01-01',
            'is_death'                      => 'nullable|boolean',
            'death_date'                    => 'nullable|date',
            'avatar'                        => 'nullable|file|mimes:jpg,jpeg,png',
            'country_id'                    => 'nullable|exists:countries,id',
            'state_id'                      => [
                'nullable',
                Rule::exists('states', 'id')->where('country_id', $country_id)
            ],
            'city_id'                       => [
                'nullable',
                Rule::exists('cities', 'id')->where('state_id', $state_id)
            ],
            'is_national_code_active'                 => 'nullable|boolean',
            'national_code'                 => [
                'sometimes',
                'required_if:is_national_code_active,1,true',
                'min:10',
                'max:10',
//                Rule::unique('users')->ignore($user_id),
//                Rule::unique('users')->where(function ($query) {
//                    return $query->where('account_id', request('account_id'));
//                }),
                new NationalCode()
            ],
            'passport_number'               => 'nullable|max:20',
            'passport_expired_at'           => 'nullable',
            'country_code'                  => 'nullable',
            'mobile'                        => 'nullable|numeric',
            'mobile_two'                    => 'nullable',
            'email'                         => "nullable|string|unique:users,email,$user_id,id|max:191",
            'email_two'                     => "nullable|string|unique:users,email,$user_id,id|max:191",
            'relation_state'                => ['nullable', UserConstant::RELATION_STATE_FOR_VALIDATION],
            'married_at'                    => 'nullable|date',
            'divorced_at'                   => 'nullable|date',
            'children_number'               => 'nullable|numeric|max:20',
            'address'                       => 'nullable|max:500',
            'is_education_force'            => 'boolean',
            'education_last_certificate'    => 'nullable|in:'.implode(',',EducationConstant::CERTIFICATES),
            'education_status'              => UserConstant::STATUS_OF_RESUME_FOR_VALIDATION,
            'is_work_experience_force'      => 'boolean',
            'work_experience_status'        => UserConstant::STATUS_OF_RESUME_FOR_VALIDATION,
            'is_language_certificate_force' => 'boolean',
            'language_certificate_status'   => UserConstant::STATUS_OF_RESUME_FOR_VALIDATION,
            'status'                        => 'in:active,suspend,fake,pending',
            'auth_status'                   => UserConstant::STATUS_OF_AUTH_FOR_VALIDATION,
            'client_note'                   => 'nullable|max:1024',
            'lang'                          => 'in:fa,en',
            'description'                   => 'nullable',
            'language_check_level_date'                   => 'nullable|date',
            'language_check_level'                   => 'nullable|in:'.implode(',',LanguageCertificateConstant::LEVELS),
            'gap_status'                    => UserConstant::STATUS_OF_RESUME_FOR_VALIDATION,
        ];


    }
}
