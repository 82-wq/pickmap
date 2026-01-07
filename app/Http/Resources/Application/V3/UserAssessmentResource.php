<?php

namespace App\Http\Resources\Application\V3;

use Carbon\Carbon;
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
            'assessment_date' => $this->convertDates($this->assessment_date),
            'medias' => UserMediaResource::collection($this->whenLoaded('userMedias'))
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }
}
