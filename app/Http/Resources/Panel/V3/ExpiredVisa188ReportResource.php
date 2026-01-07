<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\UserSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpiredVisa188ReportResource extends JsonResource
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
            'length_of_stay' => $this->length_of_stay,
            'apply' =>  !empty($this->apply) ? new ApplySummeryResource($this->apply) : null,
        ];
    }
}
