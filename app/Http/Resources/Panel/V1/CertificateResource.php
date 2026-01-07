<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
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
            'title' => $this->title,
            'visa_id' => $this->visa_id,
            'apply_id' => $this->apply_id,
            'visa' => !empty($this->visa) ? $this->visa : null,
            'visas' => !empty($this->visas) ? $this->visas : null,
            'apply' => !empty($this->apply) ? $this->apply : null,
            'start_date' => $this->start_date,
            'show_start_date' => $this->show_start_date,
            'start_date_jalali' => date_to_jdate($this->start_date, false),
            'end_date' => $this->end_date,
            'show_end_date' => $this->show_end_date,
            'end_date_jalali' => date_to_jdate($this->end_date, false),
            'company_name' => $this->company_name,
            'link' => $this->link,
            'description' => $this->description,
            'communication' => $this->communication,
            'communication_fa' => __($this->communication),
            'status' => $this->status,
            'reject_note' => $this->reject_note,
            'medias' => UserMediaResource::collection($this->userMedias),
//            'medias' => CertificateMediaResource::collection($this->certificateMedias)
        ];
    }


    private function convertUsedForList($usedFor): array
    {
        $usedForList = array_filter(explode(',', $usedFor));
        return array_map(function ($item) {
            return WorkExperienceConstant::createUsedForItem($item);
        }, $usedForList);
    }
}
