<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\WorkExperienceConstant;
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
            'id'                 => $this->id,
            'status'             => $this->status,
            'country'            => CountryResource::make($this->country),
            'state'              => StateResource::make($this->state),
            'city'               => CityResource::make($this->city),
            'from_date'          => $this->show_from_date,
            'from_date_jalali'   => date_to_jdate($this->from_date,false),
            'to_date'            => $this->show_to_date,
            'to_date_jalali'     => date_to_jdate($this->to_date,false),
            'description'        => $this->description,
            'training_country'   => CountryResource::make($this->trainingCountry),
            'training_state'     => StateResource::make($this->trainingState),
            'training_city'      => CityResource::make($this->trainingCity),
            'training_from_date' => $this->show_training_from_date,
            'training_from_date_jalali' => date_to_jdate($this->training_from_date,false),
            'training_to_date'   => $this->show_training_to_date,
            'training_to_date_jalali'   => date_to_jdate($this->training_to_date,false),
            'military_body'   => $this->military_body,
            'service_body'   => $this->service_body,
            'medias'             => UserMediaResource::collection($this->whenLoaded('userMedias')),
            'mediasArchive'             => UserMediaArchiveResource::collection($this->whenLoaded('userMediasArchive'))
        ];
    }

}
