<?php

namespace App\Http\Resources\Panel\V1;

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
            'id'                 => $this->id,
            'type'               => EducationConstant::getCertificateItem($this->type),
            'name'               => $this->name,
            'university_section' => $this->university_section,
            'country'            => new CountryResource($this->country),
            'state'              => new StateResource($this->state),
            'city'               => new CityResource($this->city),
            'from_date'          => $this->show_from_date,
            'from_date_jalali'          => date_to_jdate($this->from_date,false),
            'to_date'            => $this->show_to_date,
            'to_date_jalali'            => date_to_jdate($this->to_date,false),
            'is_until_now'       => HandleBooleanForResource($this->is_until_now),
            'address'            => $this->address,
            'average'            => $this->average,
            'field'              => $this->field,
            'campus_name'        => $this->campus_name,
            'degree_type'        => EducationConstant::getItem($this->degree_type),
            'status'             => $this->status,
            'reject_note'        => $this->reject_note,
            'medias'             => UserMediaResource::collection($this->userMedias),
            'mediasArchive'      => UserMediaArchiveResource::collection($this->userMediasArchive)
        ];
    }
}
