<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\AddressConstant;
use Illuminate\Http\Resources\Json\JsonResource;

class UserCitizenshipResource extends JsonResource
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


            'start_date' => $this->show_start_date,
            'show_start_date_jalali' => date_to_jdate($this->start_date,true,'Y/m/d'),
            'end_date' => $this->show_end_date,
            'show_end_date_jalali' => date_to_jdate($this->end_date,true,'Y/m/d'),

            'created_at' => $this->show_created_at,
            'updated_at' => $this->show_updated_at,
        ];
    }
}
