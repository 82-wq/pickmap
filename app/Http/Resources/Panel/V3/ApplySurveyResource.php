<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplySurveyResource extends JsonResource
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
            'id' => (int)$this->id,
            'user_id' => (int)$this->user_id,
            'apply_id' => (int)$this->apply_id,
            'visa_id' => (int)$this->visa_id,
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : null,
            'survey_id' => (int)$this->survey_id,
            'survey' => !empty($this->survey) ? new SurveySummeryResource($this->survey) : null,
            'label_id' => (int)$this->label_id,
            'label' => !empty($this->label) ? new LabelSummeryResource($this->label) : null,
            'operator_id' => (int)$this->operator_id,
            'operator' => !empty($this->operator) ? new UserSummeryResource($this->operator) : null,
            'created_at' => $this->show_created_at,
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'created_at_time_jalali' => date_to_jdate($this->created_at, true, 'H:i'),

            'apply_survey_result' => !empty($this->applySurveyResult) ? ApplySurveyResultResource::collection($this->applySurveyResult) : null,
        ];
    }
}
