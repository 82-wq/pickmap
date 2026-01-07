<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\TicketConstant;
use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\TicketAssign;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyResource extends JsonResource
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
            'visa_id' => $this->visa_id,
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : NULL,
            'label_id' => $this->label_id,
            'label' => !empty($this->label) ? new LabelSummeryResource($this->label) : NULL,
            'title' => $this->title,
            'number_of_questions' => $this->surveyQuestionsCount->count(),
            'is_active' => (boolean) $this->is_active,
            'is_for_visa' => (boolean) $this->is_for_visa,
            'survey_questions' => !empty($this->surveyQuestions)
                ? SurveyQuestionResource::collection($this->surveyQuestions)
                : null
        ];
    }
}
