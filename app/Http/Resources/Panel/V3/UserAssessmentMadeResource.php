<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\AssessmentMadeConstant;
use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserAssessmentMadeResource extends JsonResource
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
            'user_id' => $this->user_id,
            'user' => !empty($this->user) ? new UserSimpleResource($this->user) : NULL,

            'assessment_result' => $this->assessment_result,
            'assessment_result_lis' => $this->generateAsseeementMadeResultList(),
            'assessment_result_translation' => __($this->assessment_result),
            'final_course_code' => $this->final_course_code,

            'date_received' => $this->show_date_received,
            'date_received_jalali' => date_to_jdate($this->date_received,true,'Y/m/d'),

            'description' => $this->description,
            'created_at' => $this->show_created_at,
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'updated_at' => $this->show_updated_at,
        ];
    }

    private function generateAsseeementMadeResultList()
    {
        $arr = [];
        if (!empty(AssessmentMadeConstant::AdmissionResult)) {
            foreach (AssessmentMadeConstant::AdmissionResult as $item) {
                $arr[] = ['value' => $item, 'label' => __($item)];
            }
        }
        return $arr;

    }
}
