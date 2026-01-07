<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\UserSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpiredVisaExtensionReportResource extends JsonResource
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
            'visa_188_ext_visa_expiry_date' => $this->show_visa_188_ext_visa_expiry_date,
            'apply' =>  !empty($this->apply) ? new ApplySummeryResource($this->apply) : null,
        ];
    }
}
