<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplySurveyResultResource extends JsonResource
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
            'apply_survey_id' => (int) $this->apply_survey_id,
            'survey_question_id' => (int) $this->survey_question_id,
            'survey_question' => !empty($this->surveyQuestion) ? $this->surveyQuestion : null,
            'survey_question_item_id' => (int) $this->survey_question_item_id,
            'survey_question_item' => !empty($this->surveyQuestionItem) ? $this->surveyQuestionItem : null,
            'question_value' => $this->question_value,
        ];
    }
}
