<?php

namespace App\Http\Requests\Api\Panel\V3\UserWorkExperience;


use App\Constants\AddressConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(
            [
                'user_id' => $this->route('user'),
                ]);
    }

    public function rules()
    {
        return [
            'user_id'          => 'required|numeric|exists:users,id',
            'country_id'       => 'required|exists:countries,id',
            'state_id'         => 'nullable|exists:states,id',
            'city_id'          => 'nullable|exists:cities,id',
            'title'            => 'required|string',
            'company'          => 'required|string',
            'address'          => 'nullable|string',
            'from_date'        => 'nullable|string',
            'to_date'          => 'nullable|string',
            'is_until_now'     => 'nullable|string',
            'hours'            => 'nullable|numeric',
            'description'      => 'nullable|string',
        ];

    }
}
