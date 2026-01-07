<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserEducationResource extends JsonResource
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
            'type' => $this->type,
            'type_label' => str_replace('_',' ',strtoupper($this->type)),
            'type_list' => $this->generateTypeList(),

            'name' => $this->name,
            'university_section' => $this->university_section,

            'country_id' => $this->country_id,
            'country' => !empty($this->country) ? new CountrySummeryResource($this->country) : null,
            'state_id' => $this->state_id,
            'state' => !empty($this->state) ? new StateSummeryResource($this->state) : null,
            'city_id' => $this->city_id,
            'city' => !empty($this->city) ? new CitySummeryResource($this->city) : null,

            'from_date' => $this->show_from_date,
            'from_date_jalali' =>  date_to_jdate($this->from_date, true,'Y/m/d'),
            'to_date' => $this->show_to_date,
            'to_date_jalali' =>  date_to_jdate($this->to_date, true,'Y/m/d'),

            'is_until_now' => (bool) $this->is_until_now,
            'address' => $this->address,
            'average' => $this->average,
            'field' => $this->field,
            'campus_name' => $this->campus_name,
            'degree_type' => $this->degree_type,
            'degree_type_label' => __($this->degree_type),
            'degree_type_list' => $this->generateDegreeTypeList(),


            'status' => $this->status,
            'status_translation' => __($this->status),
            'status_list' => $this->generateStatusList(),
            'reject_note' => $this->reject_note,


            'medias' => UserMediaResource::collection($this->userMedias),
            'mediasArchive' => UserMediaArchiveResource::collection($this->userMediasArchive)
        ];
    }

    private function generateTypeList()
    {
        $arr = [];
        if (!empty(EducationConstant::CERTIFICATES)) {
            foreach (EducationConstant::CERTIFICATES as $item) {
                $arr[] = ['value' => $item, 'label' => __($item)];
            }
        }
        return $arr;
    }

    private function generateDegreeTypeList()
    {
        $arr = [];
        if (!empty(EducationConstant::DEGREE_TYPES)) {
            foreach (EducationConstant::DEGREE_TYPES as $item) {
                $arr[] = ['value' => $item, 'label' => __($item)];
            }
        }
        return $arr;
    }

    private function generateStatusList()
    {
        $arr = [];
        if (!empty(EducationConstant::STATUES)) {
            foreach (EducationConstant::STATUES as $item) {
                $arr[] = ['value' => $item, 'label' => __($item)];
            }
        }
        return $arr;
    }




}
