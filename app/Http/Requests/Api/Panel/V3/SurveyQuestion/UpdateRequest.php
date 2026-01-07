<?php

namespace App\Http\Requests\Api\Panel\V3\SurveyQuestion;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use App\Constants\SurveyConstant;
use App\Http\Requests\BaseRequest;

class UpdateRequest extends BaseRequest
{
    public function rules():array
    {
        return [
            'id' => 'required|numeric|exists:survey_questions,id',
            'survey_id' => 'required|numeric|exists:survey,id',
            'type' => 'required|string|in:'.implode(',',SurveyConstant::SURVEY_QUESTION_TYPES),
            'title' => 'required|string|max:191',
            'is_required' => 'nullable|numeric|max:1',
        ];
    }
}
