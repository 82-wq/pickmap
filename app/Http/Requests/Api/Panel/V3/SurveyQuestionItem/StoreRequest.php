<?php

namespace App\Http\Requests\Api\Panel\V3\SurveyQuestionItem;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    public function rules():array
    {
        return [
            'survey_question_id' => 'required|numeric|exists:survey_questions,id',
            'item_label' => 'required|string|max:191',
            'item_value' => 'required|string|max:191',
        ];

    }
}
