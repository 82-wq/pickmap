<?php

namespace App\Http\Requests\Api\Panel\V1\CompanyInformation;

use App\Constants\BusinessInformationConstant;
use Illuminate\Foundation\Http\FormRequest;

class CompanyInformationUpdateRequest extends FormRequest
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
            'abn' => 'nullable|integer',
            'registration_date' => 'nullable|date',
            'number_of_shares' => 'nullable|integer',
            'business_activity' => 'nullable|string',
        ];
    }
}
