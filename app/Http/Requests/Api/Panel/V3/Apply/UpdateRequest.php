<?php

namespace App\Http\Requests\Api\Panel\V3\Apply;

use App\Constants\ApplyAssessmentConstant;
use App\Constants\ApplyConstant;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{

    protected function prepareForValidation() {}

    public function rules()
    {
        return [
            'id' => 'required|integer|exists:applies,id',
            'user_id' => 'required|integer|exists:users,id',
            'visa_id' => 'required|integer|exists:visas,id',
            'label_id' => 'nullable|integer|exists:labels,id',
            'country_id' => 'required|integer|exists:countries,id',
            'state_id' => 'required|integer|exists:states,id',
            'city_id' => 'required|integer|exists:cities,id',
            'lawyer_id' => 'required|integer|exists:users,id',
            'execution_id' => 'required|integer|exists:users,id',
            'accountant_id' => 'required|integer|exists:users,id',
            'audit_agent_id' => 'required|integer|exists:users,id',
            'contract_package_id' => 'required|integer|exists:contract_packages,id',


            'file_number' => 'required|string',
            'contract_type' => 'required|in:'.implode(',',ApplyConstant::ContractType),
            'status' => 'required|in:'.implode(',',ApplyConstant::Status),
            'contract_status' => 'required|in:'.implode(',',ApplyConstant::contract_status),
            'regional' => 'required|in:'.implode(',',ApplyConstant::REGIONALS),
            'case_number' => 'required|integer|max:15',


            'introduction_gift_wallet' => 'nullable|numeric',
            'gift_wallet' => 'nullable|numeric',
            'use_gift_wallet' => 'nullable|numeric',
            'balance_gift_wallet' => 'nullable|numeric',

            'state_requirements' => 'required|string|max:1000', //delete
            'en_state_requirements' => 'required|string|max:1000', //delete
            'description' => 'required|string|max:3000', // delete
        ];

    }
}
