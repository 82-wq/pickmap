<?php

namespace App\Http\Requests\Api\Panel\V1\BusinessInformation;

use App\Constants\BusinessInformationConstant;
use Illuminate\Foundation\Http\FormRequest;

class BusinessInformationUpdateRequest extends FormRequest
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
            'apply_id' => 'required|exists:applies,id',
            'user_id' => 'required|exists:users,id',
            'visa_id' => 'required|exists:visas,id',
            'main_application_188' => 'nullable',
            'invitation_date_188' => 'nullable|date',
            'lodge_date_188' => 'nullable|date',
            'first_arrival_to_state' => 'nullable|date',
            'date_of_grant' => 'nullable|date',
            'length_of_stay' => 'nullable|date',
            'nominated_by' => 'nullable|exists:states,id',
            'state_requirements_link' => 'nullable|string',
            'document_link' => 'nullable|string',
            'eoi_date' => 'nullable|date',
            'state_status' => 'nullable|in:'.implode(',',BusinessInformationConstant::State_status),
            'business_type' => 'nullable|in:'.implode(',',BusinessInformationConstant::Business_type),
            'business_acquisition_date_of_commencement' => 'nullable|date',
            'price_of_purchase_business' => 'nullable|string',
            'goodwill' => 'nullable|string',
            'equipment' => 'nullable|string',
            'business_acquisition_primary_address_of_business' => 'nullable|string',
            'business_acquisition_description' => 'nullable|string',
            'tenant' => 'nullable|string',
            'term_of_the_lease' => 'nullable|string',
            'lease_agreement_date_of_commencement' => 'nullable|date',
            'lease_expire_date' => 'nullable|date',
            'lease_agreement_primary_address_of_business' => 'nullable|string',
            'lease_agreement_description' => 'nullable|string',
            'plan_to_apply' => 'nullable|in:'.implode(',',BusinessInformationConstant::Plan_to_apply),
            'employee_status' => 'nullable|in:'.implode(',',BusinessInformationConstant::Employee_status),
            'net_assets' => 'nullable',
            'number_of_employees' => 'nullable',
            'state_employee_requirement' => 'nullable',
            'employee_requirement_description' => 'nullable',
            'additional_information' => 'nullable|string',
            'migration_agent_comment_1' => 'nullable|string',
            'migration_agent_comment_2' => 'nullable|string',
            'is_visa_188_ext_visa_holder' => 'nullable',
            'visa_188_ext_visa_grant_date' => 'nullable|date',
            'visa_188_ext_visa_expiry_date' => 'nullable|date',
        ];
    }
}
