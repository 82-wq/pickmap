<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\BusinessStartOperatingResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessInformationReportResource extends JsonResource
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
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'invitation_date_188' => $this->show_invitation_date188,
            'lodge_date_188' => $this->show_lodge_date188,
            'date_of_grant' => $this->show_date_of_grant,
            'length_of_stay' => $this->show_length_of_stay,
            'first_arrival_to_state' => $this->show_first_arrival_to_state,
            'visa_188_ext_visa_grant_date' => $this->show_visa188_ext_visa_grant_date,
            'visa_188_ext_visa_expiry_date' => $this->show_visa188_ext_visa_expiry_date,
            'apply' =>  !empty($this->apply) ? new ApplyResource($this->apply) : null,
            'first_business_start_operating' =>  !empty($this->firstBusinessStartOperating) ? new BusinessStartOperatingResource($this->firstBusinessStartOperating) : null,
        ];
    }
}
