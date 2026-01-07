<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class SponsorInfoResource extends JsonResource
{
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
            'id'    => $this->id,
            'uuid'    => $this->uuid,
            'first_name'    => $this->first_name,
            'last_name'    => $this->last_name,
            'email'    => $this->email,
            'phone_number'    => $this->phone_number,
            'description'    => $this->description,
        ];
    }




}
