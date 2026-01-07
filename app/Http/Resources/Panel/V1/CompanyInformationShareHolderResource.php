<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanyInformationShareHolderResource extends JsonResource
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
            'have_registration_name' => $this->abn,
            'registration_date' => $this->registration_date,
            'company_name' => $this->number_of_shares,
            'principal_place_of_business' => $this->business_activity,
            'business_activity' => $this->business_activity,
        ];
    }
}
