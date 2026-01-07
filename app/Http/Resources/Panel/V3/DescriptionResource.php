<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class DescriptionResource extends JsonResource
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
            'id' => $this->id,
            'description' => $this->description,
            'description_short' => shortText(strip_tags($this->description),55),
            'creator_id' => $this->creator_id,
            'created_at' => $this->created_at,
            'created_at_jalali' => date_to_jdate($this->created_at,true,'Y/m/d'),
            'creator' => !empty($this->creator) ? new UserSummeryResource($this->creator) : null,
        ];
    }
}
