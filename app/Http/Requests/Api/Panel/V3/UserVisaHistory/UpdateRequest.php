<?php

namespace App\Http\Requests\Api\Panel\V3\UserVisaHistory;


use App\Constants\AddressConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use App\Http\Requests\BaseRequest;
use Carbon\Carbon;

class UpdateRequest extends BaseRequest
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
            'user_id' => 'required|numeric|exists:users,id',
            'visa_type' => 'required|max:191',
            'is_rejected' => 'required',
            'has_assessment' => 'required',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
            'get_at' => 'nullable|date|exclude_if:is_rejected,1',
            'enter_country_at' => 'nullable|date|exclude_if:is_rejected,1',
            'exit_country_at' => 'nullable|date|exclude_if:is_rejected,1',
            'travel_reason' => 'nullable|max:500|exclude_if:is_rejected,1',
            'rejected_at' => 'nullable|date|exclude_if:is_rejected,0',
            'reject_reason' => 'nullable|max:500|exclude_if:is_rejected,0',
            'families' => 'nullable|exclude_if:is_rejected,1|max:1024',
        ];
    }
}
