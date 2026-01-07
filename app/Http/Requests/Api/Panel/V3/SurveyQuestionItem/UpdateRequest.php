<?php

namespace App\Http\Requests\Api\Panel\V3\SurveyQuestionItem;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use App\Http\Requests\BaseRequest;

class UpdateRequest extends BaseRequest
{
    public function rules():array
    {
        return [
            'id' => 'required|numeric|exists:survey_question_items,id',
            'survey_question_id' => 'required|numeric|exists:survey_questions,id',
            'item_label' => 'required|string|max:191',
            'item_value' => 'required|string|max:191',
        ];
    }
}
