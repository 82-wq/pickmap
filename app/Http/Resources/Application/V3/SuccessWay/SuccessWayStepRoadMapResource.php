<?php

namespace App\Http\Resources\Application\V3\SuccessWay;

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
            'name' => $this->name,
            'description' => $this->description,
            'position' => $this->position,
            'image_url' => $this->image_url,
            'link' => $this->link,
        ];
    }
}
