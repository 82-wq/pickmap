<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class SuccessWayStepRoadMapResource extends JsonResource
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
            'success_way_steps_id' => $this->success_way_steps_id,
            'name' => $this->name,
            'description' => $this->description,
            'short_description' => shortText($this->description,50),
            'position' => $this->position,
            'image_url' => $this->image_url,

            'link' => $this->link,

            'created_at' => changeDateFormat($this->created_at,'Y/m/d'),
            'updated_at' => changeDateFormat($this->updated_at,'Y/m/d'),


        ];
    }
}
