<?php

namespace App\Http\Resources\Application\V3;

use App\Constants\UserMilitaryConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserMilitaryResource extends JsonResource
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
            'status'             => UserMilitaryConstant::getItem($this->status),
            'country'            => CountryResource::make($this->country),
            'state'              => StateResource::make($this->state),
            'city'               => CityResource::make($this->city),
            'from_date'          => $this->convertDates($this->from_date),
            'to_date'            => $this->convertDates($this->to_date),
            'description'        => $this->description,
            'training_country'   => CountryResource::make($this->trainingCountry),
            'training_state'     => StateResource::make($this->trainingState),
            'training_city'      => CityResource::make($this->trainingCity),
            'training_from_date' => $this->convertDates($this->training_from_date),
            'training_to_date'   => $this->convertDates($this->training_to_date),
            'military_body'   => $this->military_body,
            'service_body'   => $this->service_body,
            'medias'             => UserMediaResource::collection($this->whenLoaded('userMedias'))
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }

}
