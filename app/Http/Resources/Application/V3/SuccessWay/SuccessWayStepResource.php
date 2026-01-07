<?php

namespace App\Http\Resources\Application\V3\SuccessWay;

use Illuminate\Http\Resources\Json\JsonResource;

class SuccessWayStepResource extends JsonResource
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
            'success_ways_id' => $this->success_ways_id,
            'description' => $this->description,
            'short_description' => shortText($this->description,50),
            'position' => $this->position,
            'image_url' => $this->image_url,

            'created_at' => changeDateFormat($this->created_at,'Y/m/d'),
            'updated_at' => changeDateFormat($this->updated_at,'Y/m/d'),


        ];
    }
}
