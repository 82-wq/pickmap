<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyAssessmentWorkExperienceScoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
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
            'apply_assessment_id' => $this->apply_assessment_id,
            'job_line' => $this->job_line,
            'start_work_experience_date' => $this->show_start_work_experience_date,
            'end_work_experience_date' => $this->show_end_work_experience_date,
            'country' => $this->country,
//            'created_at' => $this->show_created_at,
//            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
//            'updated_at' => $this->show_updated_at,
        ];
    }
}
