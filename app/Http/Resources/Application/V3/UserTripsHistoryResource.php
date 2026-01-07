<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Panel\V1\UserMediaArchiveResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserTripsHistoryResource extends JsonResource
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
            'is_visa_needed'      => HandleBooleanForResource($this->is_visa_needed),
            'country'          => new CountryResource($this->country),
            'state'            => new StateResource($this->state),
            'city'             => new CityResource($this->city),
            'enter_country_at' => $this->convertDates($this->enter_country_at),
            'show_enter_country_at_jalali' => $this->show_enter_country_at_jalali,
            'exit_country_at'  => $this->convertDates($this->exit_country_at),
            'show_exit_country_at_jalali'  => $this->show_exit_country_at_jalali,
            'families'         => $this->families,
            'travel_reason'    => $this->travel_reason,
            'medias'           => UserMediaResource::collection($this->whenLoaded('userMedias')),
            'mediasArchive'           => UserMediaArchiveResource::collection($this->whenLoaded('userMediasArchive'))
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }
}
