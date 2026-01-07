<?php

namespace App\Http\Requests\Api\Panel\V3\Apply;


use App\Constants\ApplyAssessmentConstant;
use App\Constants\ApplyConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        //operator_id = 12136 == unknown user by role ExecutionAgent
        $this->merge(
            [
                'case_status' => 'active',
                'is_active' => 1,
                //'operator_id' => 12136,
                'contract_type' => ApplyConstant::ContractType_Dollar,
                'regional' => ApplyConstant::REGIONAL_Not_defined_yet,
            ]
        );
    }

    public function rules()
    {

        return [
            'user_id' => 'required|integer|exists:users,id',
            'visa_id' => 'required|integer|exists:visas,id',
            'label_id' => 'nullable|integer|exists:labels,id',
            'country_id' => 'required|integer|exists:countries,id',
            'state_id' => 'nullable|integer|exists:states,id',
            'city_id' => 'nullable|integer|exists:cities,id',
            'lawyer_id' => 'required|integer|exists:users,id',
            'execution_id' => 'required|integer|exists:users,id',
            'operator_id' => 'required|integer|exists:users,id',
            'accountant_id' => 'nullable|integer|exists:users,id',
            'audit_agent_id' => 'nullable|integer|exists:users,id',
            'contract_package_id' => 'required|integer|exists:contract_packages,id',


            'file_number' => 'required|string',
//            'contract_type' => 'required|in:' . implode(',', ApplyConstant::ContractType),
            'status' => 'required|in:' . implode(',', ApplyConstant::Status),
//            'contract_status' => 'required|in:' . implode(',', ApplyConstant::contract_status),
            'regional' => 'required|in:' . implode(',', ApplyConstant::REGIONALS),
            'case_number' => 'required|integer|max:15',

            //contract file
            'file' => 'nullable|mimes:pdf|max:20480',


            //            'introduction_gift_wallet' => 'nullable|numeric',
            //            'gift_wallet' => 'nullable|numeric',
            //            'use_gift_wallet' => 'nullable|numeric',
            //            'balance_gift_wallet' => 'nullable|numeric', //delete

            'state_requirements' => 'nullable|string|max:1000', //delete
            'en_state_requirements' => 'nullable|string|max:1000', //delete
            //            'description' => 'required|string|max:3000', // delete
            'contract_end_date' => 'nullable|date',
            'contract_start_date' => 'nullable|date',
            'sign_contract_date' => 'nullable|date',
            'delivery_date_to_executive' => 'required|date',
            'delivery_date_to_client' => 'required|date',
        ];

    }
}
