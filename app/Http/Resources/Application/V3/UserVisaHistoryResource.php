<?php

namespace App\Http\Resources\Application\V3;

use Carbon\Carbon;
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
            'country'          => $this->country_id == 0
                ? ['id'=>0,'full_name'=>'Shingen visa']
                : new CountryResource($this->country),
            'country_id'       => $this->country_id,
            'state'            => new StateResource($this->state),
            'city'             => new CityResource($this->city),
            'visa_type'        => $this->visa_type,
            'get_at'           => $this->convertDates($this->get_at),
            'expired_at'           => $this->convertDates($this->expired_at),
//            'enter_country_at' => $this->convertDates($this->enter_country_at),
//            'exit_country_at'  => $this->convertDates($this->exit_country_at),
//            'families'         => $this->families,
//            'travel_reason'    => $this->travel_reason,
            'rejected_at'      => $this->convertDates($this->rejected_at),
            'reject_reason'    => $this->reject_reason,
            'has_assessment'   => HandleBooleanForResource($this->has_assessment),
            'medias'           => UserMediaResource::collection($this->whenLoaded('userMedias'))
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }
}
