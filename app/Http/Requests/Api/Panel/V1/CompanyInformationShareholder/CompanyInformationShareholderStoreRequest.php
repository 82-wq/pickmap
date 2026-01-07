<?php

namespace App\Http\Requests\Api\Panel\V1\CompanyInformationShareholder;

use App\Constants\BusinessInformationConstant;
use Illuminate\Foundation\Http\FormRequest;

class CompanyInformationShareholderStoreRequest extends FormRequest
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
            'company_information_id' => 'required|exists:company_information,id',
            'name' => 'nullable|string',
            'director' => 'nullable|boolean',
            'spouse' => 'nullable|boolean',
            'third_party' => 'nullable|boolean',
            'main_applicant_188' => 'nullable|boolean',
            'number_of_share' => 'nullable|integer',
        ];
    }
}
