<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\UserSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class GoingToYear2BusinessReportResource extends JsonResource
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
            'starting_the_second_year_of_business_date' => $this->starting_the_second_year_of_business_date,
            'apply' =>  !empty($this->businessInformation->apply) ? new ApplySummeryResource($this->businessInformation->apply) : null,
        ];
    }
}
