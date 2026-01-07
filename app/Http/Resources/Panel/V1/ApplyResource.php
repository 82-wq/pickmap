<?php

namespace App\Http\Resources\Panel\V1;

use App\Http\Resources\Panel\V3\UserSummeryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'id'                       => $this->id,
            'file_number'              => $this->file_number,
            'user'                     => !empty($this->user) ? new UserSimpleResource($this->user) : NULL,
            'visa'                     => !empty($this->visa) ? new VisaSimpleResource($this->visa) : NULL,
            'country'                  => !empty($this->country) ? new CountryResource($this->country) : NULL,
            'state'                    => !empty($this->state) ? new StateResource($this->state) : NULL,
            'city'                     => !empty($this->city) ? new CityResource($this->city) : NULL,
            'lawyer'                   => !empty($this->lawyer) ? new ExpertResource($this->lawyer) : NULL,
            'execution'                => !empty($this->execution) ? new ExpertResource($this->execution) : NULL,
            'accountant'               => !empty($this->accountant) ? new ExpertResource($this->accountant) : NULL,
            'audit_agent'              => !empty($this->audit_agent) ? new ExpertResource($this->audit_agent) : NULL,
            'estimated_time'           => $this->estimated_time,
            'contract_type'            => $this->contract_type,
            'status'                   => $this->status,
            'status_fa'                => $this->status_fa,
            'main_applicant'           => $this->main_applicant,
            'regional'                 => $this->regional,
            'gift_wallet'              => $this->gift_wallet,
            'introduction_gift_wallet' => $this->introduction_gift_wallet,
            'use_gift_wallet'          => $this->use_gift_wallet,
            'balance_gift_wallet'      => $this->balance_gift_wallet,
            'description'              => $this->description,
            'en_description'           => $this->en_description,
            'state_requirements'       => $this->state_requirements,
            'en_state_requirements'    => $this->en_state_requirements,
            'created_at'               => $this->show_created_at,
            'updated_at'               => $this->show_updated_at,
            'label_id'               => $this->label_id,
            'label'               => !empty($this->label) ? $this->label : null,
            'operator'               => !empty($this->operator) ? new UserSummeryResource($this->operator) : null,
            'operator_id'               => $this->operator_id,
        ];
    }
}
