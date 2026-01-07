<?php

namespace App\Http\Resources\Panel\V3;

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
            'visa_type'        => (string) $this->visa_type,
            'is_rejected'      =>  (boolean) $this->is_rejected,
            'is_rejected_status' => (boolean) $this->is_rejected ? 'rejected' : 'accepted',
            'is_rejected_text' =>  $this->is_rejected ? 'ریجکت شده' : 'ریجکت نشده',
            'country_id'          => $this->country_id,
            'state_id'          => $this->state_id,
            'city_id'          => $this->city_id,
            'country'          => !empty($this->country) ? new CountrySummeryResource($this->country) : null,
            'state'            => !empty($this->state) ? new StateSummeryResource($this->state)  : null,
            'city'             => !empty($this->city) ? new CitySummeryResource($this->city) : null,
            'get_at'           => !empty($this->get_at) ? $this->show_get_at : null,
            'get_at_jalali'    => !empty($this->get_at) ? date_to_jdate($this->get_at,false) : null,
            'enter_country_at'           => !empty($this->enter_country_at) ? $this->enter_country_at : null,
            'rejected_at'      => !empty($this->rejected_at) ? $this->show_rejected_at : null,
            'rejected_at_jalali' => !empty($this->rejected_at)  ? date_to_jdate($this->rejected_at,false) : null,
            'reject_reason'    => $this->reject_reason,
            'families'    => $this->families,
            'travel_reason'    => $this->travel_reason,
            'has_assessment'   => (boolean) $this->has_assessment,
            'medias'           => UserMediaResource::collection($this->whenLoaded('userMedias')),
            'mediasArchive'           => UserMediaArchiveResource::collection($this->whenLoaded('userMediasArchive'))
        ];
    }
}
