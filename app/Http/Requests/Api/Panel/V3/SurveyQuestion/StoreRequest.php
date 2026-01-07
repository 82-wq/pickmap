<?php

namespace App\Http\Requests\Api\Panel\V3\SurveyQuestion;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use App\Constants\SurveyConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    public function rules():array
    {
        return [
            'survey_id' => 'required|numeric|exists:survey,id',
            'type' => 'required|string|in:'.implode(',',SurveyConstant::SURVEY_QUESTION_TYPES),
            'title' => 'required|string|max:191',
            'is_required' => 'required|numeric|max:1',
        ];

    }
}
