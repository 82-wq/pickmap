<?php

namespace App\Http\Resources\Panel\V3;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserOldPassportResource extends JsonResource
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
            'old_passport_is_active' => $this->old_passport_is_active,
            'old_passport_number' => $this->old_passport_number,
            'old_passport_first_name' => $this->old_passport_first_name,
            'old_passport_last_name' => $this->old_passport_last_name,
            'old_passport_country_id' => $this->old_passport_country_id,
            'old_passport_created_at' => Carbon::parse($this->old_passport_created_at)->format('Y/m/d'),
            'old_passport_expired_at' => Carbon::parse($this->old_passport_expired_at)->format('Y/m/d'),
            'old_passport_country' => new CountrySummeryResource($this->oldPassportCountry),
        ];
    }
}
