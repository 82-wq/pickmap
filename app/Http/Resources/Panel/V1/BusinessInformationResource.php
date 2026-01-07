<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class BusinessInformationResource extends JsonResource
{
    public function with($request)
    {
        return ['status' => 'success', 'message' => 'عملیات دریافت اطلاعات انجام شد',];
    }

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'apply_id' => $this->apply_id,
            'visa_id' => $this->visa_id,
            'user_id' => $this->user_id,
            'main_application_188' => (boolean) $this->main_application_188,
            'invitation_date_188' => $this->show_invitation_date188,
            'lodge_date_188' => $this->show_lodge_date188,
            'first_arrival_to_state' => $this->show_first_arrival_to_state,
            'date_of_grant' => $this->show_date_of_grant,
            'length_of_stay' => $this->show_length_of_stay,
            'nominated_by' => $this->nominated_by,
            'state_requirements_link' => $this->state_requirements_link,
            'eoi_date' => $this->show_eoi_date,
            'state_status' => $this->state_status,
            'document_link' => $this->document_link,
            'business_type' => $this->business_type,
            'business_acquisition_date_of_commencement' => $this->show_business_acquisition_date_of_commencement,
            'price_of_purchase_business' => $this->price_of_purchase_business,
            'goodwill' => $this->goodwill,
            'equipment' => $this->equipment,
            'business_acquisition_primary_address_of_business' => $this->business_acquisition_primary_address_of_business,
            'business_acquisition_description' => $this->business_acquisition_description,
            'tenant' => $this->tenant,
            'term_of_the_lease' => $this->term_of_the_lease,
            'lease_agreement_date_of_commencement' => $this->show_lease_agreement_date_of_commencement,
            'lease_expire_date' => $this->show_lease_expire_date,
            'lease_agreement_primary_address_of_business' => $this->lease_agreement_primary_address_of_business,
            'lease_agreement_description' => $this->lease_agreement_description,
            'plan_to_apply' => $this->plan_to_apply,
            'employee_status' => $this->employee_status,
            'net_assets' => $this->net_assets,
            'number_of_employees' => $this->number_of_employees,
            'state_employee_requirement' => $this->state_employee_requirement,
            'employee_requirement_description' => $this->employee_requirement_description,
            'additional_information' => $this->additional_information,
            'migration_agent_comment_1' => $this->migration_agent_comment_1,
            'migration_agent_comment_2' => $this->migration_agent_comment_2,
            'is_visa_188_ext_visa_holder' => (boolean) $this->is_visa_188_ext_visa_holder,
            'visa_188_ext_visa_grant_date' => $this->show_visa188_ext_visa_grant_date,
            'visa_188_ext_visa_expiry_date' => $this->show_visa188_ext_visa_expiry_date,
            'company_information' => CompanyInformationResource::collection($this->companyInformation),
            'business_name_information' => BusinessNameInformationResource::collection($this->businessNameInformation),
            'business_start_operating' => BusinessStartOperatingResource::collection($this->businessStartOperating),
        ];
    }
}
