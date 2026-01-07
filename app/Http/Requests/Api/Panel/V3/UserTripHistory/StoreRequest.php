<?php

namespace App\Http\Requests\Api\Panel\V3\UserTripHistory;


use App\Constants\AddressConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['user_id' => $this->route('user'),]);
    }

    public function rules()
    {
        return [
            'user_id'          => 'required|numeric|exists:users,id',
            'is_visa_needed'   => 'required',
            'country_id'       => 'required|exists:countries,id',
            'state_id'         => 'nullable|exists:states,id',
            'city_id'          => 'nullable|exists:cities,id',
            'enter_country_at' => 'nullable|date',
            'exit_country_at'  => 'nullable|date',
            'travel_reason'    => 'nullable|max:500',
            'families'         => 'nullable|max:1024',
        ];

    }
}
