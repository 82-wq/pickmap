<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class UserAssessmentResource extends JsonResource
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
            'course_code' => $this->course_code,
            'assessment_organization' => $this->assessment_organization,
            'assessment_date' => $this->show_assessment_date,
            'assessment_date_jalali' => date_to_jdate($this->assessment_date,false),
            'medias' => UserMediaResource::collection($this->whenLoaded('userMedias')),
            'mediasArchive'           => UserMediaArchiveResource::collection($this->whenLoaded('userMediasArchive'))
        ];
    }
}
