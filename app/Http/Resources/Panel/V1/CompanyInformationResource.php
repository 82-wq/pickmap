<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanyInformationResource extends JsonResource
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
            'abn' => $this->abn,
            'registration_date' => $this->show_registration_date,
            'number_of_shares' => $this->number_of_shares,
            'business_activity' => $this->business_activity,
            'company_information_shareholders' => $this->companyInformationShareholders,
        ];
    }
}
