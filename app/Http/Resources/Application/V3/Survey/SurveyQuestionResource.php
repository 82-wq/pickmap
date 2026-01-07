<?php

namespace App\Http\Resources\Application\V3\Survey;

use App\Constants\TicketConstant;
use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\TicketAssign;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyQuestionResource extends JsonResource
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
            'title' => $this->title,
            'survey_id' => $this->survey_id,
            'type' => $this->type,
            'position' => (int)$this->position,
            'is_required' => (boolean)$this->is_required,
            'question_items' => !empty($this->questionItems)
                ? SurveyQuestionItemsResource::collection($this->questionItems)
                : null,
        ];
    }
}
