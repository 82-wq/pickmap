<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class BusinessStartOperatingResource extends JsonResource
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
            'business_start_operating' => $this->show_business_start_operating,
            'settlement_date' => $this->show_settlement_date,
            'first_sale_date' => $this->show_first_sale_date,
            'proposed_starting_date_of_the_first_year' => $this->show_proposed_starting_date_of_the_first_year,
            'starting_the_first_year_of_business_date' => $this->show_starting_the_first_year_of_business_date,
            'starting_the_second_year_of_business_date' => $this->show_starting_the_second_year_of_business_date,
            'company_name' => $this->company_name,
            'business_activity' => $this->business_activity,
            'description' => $this->description,
        ];
    }
}
