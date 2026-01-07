<?php

namespace App\Http\Requests\Api\Panel\V1\UserMilitary;

use App\Constants\AustralianFamilyConstant;
use App\Constants\CountryConstant;
use App\Constants\UserMilitaryConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use PHPUnit\TextUI\XmlConfiguration\Constant;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
        ]);

        if (in_array($this->status, [
            UserMilitaryConstant::STATUS_MEDICAL,
            UserMilitaryConstant::STATUS_NON_MEDICAL,
            UserMilitaryConstant::STATUS_DONT_HAVE
        ])) {
            $this->merge([
                'country_id'          => null,
                'state_id'            => null,
                'city_id'             => null,
                'from_date'           => null,
                'training_country_id' => null,
                'training_state_id'   => null,
                'training_city_id'    => null,
                'training_from_date'  => null,
                'training_to_date'    => null,
            ]);
        }

        if ($this->status == UserMilitaryConstant::STATUS_DONT_HAVE) {
            $this->merge([
                'to_date' => null
            ]);
        }
    }

    public function rules()
    {
        return [
            'user_id'             => 'required|exists:users,id',
            'status'              => ['required', UserMilitaryConstant::STATUS_OF_FOR_VALIDATION],
            'country_id'          => 'nullable|exists:countries,id',
            'state_id'            => 'nullable|exists:states,id',
            'city_id'             => 'nullable|exists:cities,id',
            'from_date'           => 'nullable|date',
            'to_date'             => 'nullable|date',
            'description'         => 'nullable',
            'training_country_id' => 'nullable|exists:countries,id',
            'training_state_id'   => 'nullable|exists:states,id',
            'training_city_id'    => 'nullable|exists:cities,id',
            'training_from_date'  => 'nullable|date',
            'training_to_date'    => 'nullable|date',
            'military_body'    => 'nullable',
            'service_body'    => 'nullable',
        ];
    }
}
