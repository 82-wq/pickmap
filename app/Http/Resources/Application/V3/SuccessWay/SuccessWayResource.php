<?php

namespace App\Http\Resources\Application\V3\SuccessWay;

use App\Http\Resources\Panel\V3\SuccessWayStepResource;
use App\Http\Resources\Panel\V3\VisaSummeryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class SuccessWayResource extends JsonResource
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
            'id' => (int) $this->id,
            'name' => $this->name,
            'visa_id' => $this->visa_id,
            'visa' => !empty($this->visa) ? VisaSummeryResource::make($this->visa) : null,
            'created_at' => changeDateFormat($this->created_at,'Y/m/d'),
            'updated_at' => changeDateFormat($this->updated_at,'Y/m/d'),
            'success_way_steps' => !empty($this->successWaySteps)
                ? SuccessWayStepResource::collection($this->successWaySteps)
                : null,
        ];
    }
}
