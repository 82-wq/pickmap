<?php

namespace App\Http\Requests\Api\Panel\V1\BusinessNameInformation;

use App\Constants\BusinessInformationConstant;
use Illuminate\Foundation\Http\FormRequest;

class BusinessNameInformationUpdateRequest extends FormRequest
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
            'business_information_id' => 'required|exists:business_information,id',
            'name' => 'nullable|string',
            'have_registration_name' => 'nullable|integer',
            'registration_date' => 'nullable|date',
            'company_name' => 'nullable|string',
            'principal_place_of_business' => 'nullable|string',
            'business_activity' => 'nullable|string',
        ];
    }
}
