<?php

namespace App\Http\Requests\Api\Panel\V3\ApplyAssessmentWorkExperienceScore;


use App\Constants\ApplyAssessmentConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {

    }

    public function rules()
    {

        return [
            'apply_assessment_id' => 'required|integer|exists:apply_assessments,id',
            'job_line' => 'nullable|string',
            'start_work_experience_date' => 'nullable|date',
            'end_work_experience_date' => 'nullable|date',
            'country' => 'nullable|in:' . implode(',', ApplyAssessmentConstant::AssessmentWorkExperienceScoreCountryKey),
        ];

    }
}
