<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class BusinessNameInformationResource extends JsonResource
{
    public function with($request)
    {
        return ['status' => 'success', 'message' => 'عملیات دریافت اطلاعات انجام شد',];
    }

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'business_information_id' => $this->business_information_id,
            'name' => $this->name,
            'have_registration_name' => $this->have_registration_name,
            'registration_date' => $this->show_registration_date,
            'company_name' => $this->company_name,
            'principal_place_of_business' => $this->principal_place_of_business,
            'business_activity' => $this->business_activity,
        ];
    }
}
