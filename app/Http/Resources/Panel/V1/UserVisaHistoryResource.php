<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class UserVisaHistoryResource extends JsonResource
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
            'id'               => $this->id,
            'is_rejected'      => HandleBooleanForResource($this->is_rejected),
            'country'          => !empty($this->country) ? new CountryResource($this->country) : null,
            'state'            => !empty($this->state) ? new StateResource($this->state)  : null,
            'city'             => !empty($this->city) ? new CityResource($this->city) : null,
            'visa_type'        => $this->visa_type,
            'get_at'           => !empty($this->get_at) ? $this->show_get_at : null,
            'get_at_jalali'    => !empty($this->get_at) ? date_to_jdate($this->get_at,false) : null,
//            'enter_country_at' => $this->show_enter_country_at,
//            'enter_country_at_jalali' => date_to_jdate($this->enter_country_at,false),
//            'exit_country_at'  => $this->show_exit_country_at,
//            'exit_country_at_jalali'  => date_to_jdate($this->exit_country_at,false),
//            'families'         => $this->families,
//            'travel_reason'    => $this->travel_reason,
            'rejected_at'      => !empty($this->rejected_at) ? $this->show_rejected_at : null,
            'rejected_at_jalali'      => !empty($this->rejected_at)  ? date_to_jdate($this->rejected_at,false) : null,
            'reject_reason'    => $this->reject_reason,
            'has_assessment'   => HandleBooleanForResource($this->has_assessment),
            'medias'           => UserMediaResource::collection($this->whenLoaded('userMedias')),
            'mediasArchive'           => UserMediaArchiveResource::collection($this->whenLoaded('userMediasArchive'))
        ];
    }
}
