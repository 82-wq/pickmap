<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\AddressConstant;
use Illuminate\Http\Resources\Json\JsonResource;

class UserPermanentResidencyResource extends JsonResource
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
            'id' => (int)$this->id,
            'country_id' => $this->country_id,
            'country' => !empty($this->country) ? new CountrySummeryResource($this->country) : null,
            'created_at' => $this->show_created_at,
        ];
    }
}
