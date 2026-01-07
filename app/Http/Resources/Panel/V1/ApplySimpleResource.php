<?php

namespace App\Http\Resources\Panel\V1;

use App\Http\Resources\Panel\V3\UserSummeryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplySimpleResource extends JsonResource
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
            'id'      => $this->id,
            'file_number' => !empty($this->file_number) ? $this->file_number : NULL,
            'visa_id' => !empty($this->visa) ? $this->visa->id : NULL,
            'visa_information' => !empty($this->visa) ? $this->visa : NULL,
            'visa'    => !empty($this->visa) ? $this->visa->full_name : NULL,
            'user_id' => $this->user_id,
            'user' => !empty($this->user) ? new UserSummeryResource($this->user) : NULL,
        ];
    }
}
