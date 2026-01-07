<?php

namespace App\Http\Requests\Api\Application\V3\User;


use App\Constants\CountryConstant;
use App\Constants\EducationConstant;
use App\Constants\UserConstant;
use App\Http\Requests\BaseRequest;
use App\Rules\NationalCode;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class UpdateRequest extends BaseRequest
{
    private $activeTextFa = 'فعال';

    protected function prepareForValidation()
    {
        if ($this->old_passport_is_active == 1)
            $this->merge(['old_passport_is_active' => $this->activeTextFa ]);


        $this->addHoursToDates([
            'birth_date',
            'death_date',
            'passport_expired_at',
            'married_at',
            'divorced_at',
        ]);
    }


    public function rules()
    {
        if ($this->has('notification_token')) {
            return [
                'user_id'            => 'nullable|exists:users,id',
                'notification_token' => ''
            ];
        }

        $user_id = auth()->id();
        if ($this->has('user_id')) {
            $user_id = $this->user_id;
        }
        $country_id = $this->get('country_id');
        $state_id = $this->get('state_id');
        $military_state_id = $this->get('military_state_id');


        return [
            'user_id'                    => 'nullable|exists:users,id',
            'first_name'                 => 'sometimes|required|max:191',
            'last_name'                  => 'sometimes|required|max:191',
            'national_code'              => [
                'sometimes',
                'required',
                'min:10',
                'max:10',
                Rule::unique('users')->ignore($user_id),
                new NationalCode()
            ],
            'gender'                     => 'sometimes|required|in:male,female',
            'en_first_name'              => 'nullable|max:255|regex:/^[a-zA-Z ]+$/m',
            'en_last_name'               => 'nullable|max:255|regex:/^[a-zA-Z ]+$/m',
            'birth_date'                 => 'nullable|date',
            'is_death'                   => 'nullable|boolean',
            'death_date'                 => 'nullable|date',
            'avatar'                     => 'nullable|file|mimes:jpg,jpeg,png',
            'country_id'                 => 'nullable|exists:countries,id',
            'state_id'                   => [
                'nullable',
                Rule::exists('states', 'id')->where('country_id', $country_id)
            ],
            'city_id'                    => [
                'nullable',
                Rule::exists('cities', 'id')->where('state_id', $state_id)
            ],
            'passport_number'            => 'nullable|max:20|regex:/^[a-zA-Z0-9]+$/m',
            'passport_expired_at'        => 'nullable|date',
            'country_code'               => 'nullable',
            'mobile'                     => 'nullable|numeric',
            'email'                      => "nullable|string|unique:users,email,$user_id,id|max:191",
            'relation_state'             => ['nullable', UserConstant::RELATION_STATE_FOR_VALIDATION],
            'married_at'                 => 'nullable|date',
            'divorced_at'                => 'nullable|date',
            'children_number'            => 'nullable|numeric|max:20',
            'education_last_certificate' => 'in:'.implode(',',EducationConstant::CERTIFICATES),
            'lang'                       => 'in:fa,en',

            'old_passport_is_active'     => 'sometimes|in:0,'.$this->activeTextFa,
            'old_passport_country_id'    => 'nullable|required_if:old_passport_is_active,'.$this->activeTextFa.'|exists:countries,id',
            'old_passport_number'        => 'nullable|required_if:old_passport_is_active,'.$this->activeTextFa,
            'old_passport_first_name'    => 'nullable|required_if:old_passport_is_active,'.$this->activeTextFa,
            'old_passport_last_name'     => 'nullable|required_if:old_passport_is_active,'.$this->activeTextFa,
            'old_passport_created_at'    => 'nullable|required_if:old_passport_is_active,'.$this->activeTextFa.'|date',
            'old_passport_expired_at'    => ['nullable','required_if:old_passport_is_active,'.$this->activeTextFa,'date','after:old_passport_created_at'],
        ];
    }

    protected function passedValidation():void
    {
        if ($this->old_passport_is_active == $this->activeTextFa)
            $this->merge(['old_passport_is_active' => 1]);
        else
            $this->merge(['old_passport_is_active' => 0]);


        // If the 'old_passport_is_active' is 0, we null all its attributes
        if ($this->old_passport_is_active == 0|| ! $this->old_passport_is_active)
        {
            $this->merge([
                'old_passport_country_id'    => null,
                'old_passport_number'        => null,
                'old_passport_first_name'    => null,
                'old_passport_last_name'     => null,
                'old_passport_created_at'    => null,
                'old_passport_expired_at'    => null,
            ]);
        }
    }


    private function addHoursToDates(array $keys)
    {
        $added_to_dates = " 00:00:00";
        foreach ($keys as $key) {
            if ($this->has($key) && !empty($this[$key])) {
                $this->request->set($key, $this[$key] . $added_to_dates);
            }
        }
    }
}
