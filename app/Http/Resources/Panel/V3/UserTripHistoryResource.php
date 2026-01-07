<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class UserTripHistoryResource extends JsonResource
{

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
            'is_visa_needed' => (boolean)$this->is_visa_needed,
            'country_id' => $this->country_id,
            'state_id' => $this->state_id,
            'city_id' => $this->city_id,
            'country' => !empty($this->country) ? new CountrySummeryResource($this->country) : null,
            'state' => !empty($this->state) ? new StateSummeryResource($this->state) : null,
            'city' => !empty($this->city) ? new CitySummeryResource($this->city) : null,

            'enter_country_at' => !empty($this->enter_country_at) ? $this->show_enter_country_at : null,
            'enter_country_at_jalali' => !empty($this->enter_country_at)
                ? date_to_jdate($this->enter_country_at,true,'Y/m/d') : null,
            'exit_country_at' => !empty($this->exit_country_at) ? $this->show_exit_country_at : null,
            'exit_country_at_jalali' => !empty($this->exit_country_at)
                ? date_to_jdate($this->exit_country_at,true,'Y/m/d') : null,
            'families' => $this->families,
            'travel_reason' => (boolean)$this->travel_reason,

            'medias' => UserMediaResource::collection($this->whenLoaded('userMedias')),
            'mediasArchive' => UserMediaArchiveResource::collection($this->whenLoaded('userMediasArchive'))
        ];
    }
}
