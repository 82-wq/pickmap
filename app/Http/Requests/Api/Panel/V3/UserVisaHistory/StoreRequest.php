<?php

namespace App\Http\Requests\Api\Panel\V3\UserVisaHistory;


use App\Constants\AddressConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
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
            'is_rejected'      => 'required',
            'has_assessment'   => 'nullable',
            'visa_type'        => 'required|max:191',
            'country_id'       => 'required|exists:countries,id',
            'state_id'         => 'nullable|exists:states,id',
            'city_id'          => 'nullable|exists:cities,id',
            'get_at'           => 'nullable|date',
            'enter_country_at' => 'nullable|date',
            'exit_country_at'  => 'nullable|date',
            'travel_reason'    => 'nullable|max:500',
            'rejected_at'      => 'nullable|date',
            'reject_reason'    => 'nullable|max:500',
            'families'         => 'nullable|exclude_if:is_rejected,1|max:1024',
        ];

    }
}
