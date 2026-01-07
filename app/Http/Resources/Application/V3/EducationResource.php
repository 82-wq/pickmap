<?php

namespace App\Http\Resources\Application\V3;

use App\Constants\EducationConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class EducationResource extends JsonResource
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
            'id'           => $this->id,
            'type'         => EducationConstant::getCertificateItem($this->type),
            'name'         => $this->name,
            'country'      => new CountryResource($this->country),
            'state'        => new StateResource($this->state),
            'city'         => new CityResource($this->city),
            'from_date'    => $this->convertDates($this->from_date),
            'to_date'      => $this->convertDates($this->to_date),
            'is_until_now' => HandleBooleanForResource($this->is_until_now),
            'address'      => $this->address,
            'average'      => $this->average,
            'field'        => $this->field,
            'status'       => $this->status,
            'reject_note'  => $this->reject_note,
            'campus_name'  => $this->campus_name,
            'degree_type'  => EducationConstant::getItem($this->degree_type),
            'medias'       => UserMediaResource::collection($this->whenLoaded('userMedias')),
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }
}
