<?php

namespace App\Http\Requests\Api\Panel\V3\ApplyAssessment;

use App\Constants\ApplyAssessmentConstant;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{

    protected function prepareForValidation() {}

    public function rules()
    {

        return [
            'id' => 'required|integer|exists:apply_assessments,id',
            'user_id' => 'required|integer|exists:users,id',
            'apply_id' => 'required|integer|exists:applies,id',
            'visa_id' => 'required|integer|exists:visas,id',
            'apply_assessment_operator_id' => 'nullable|integer|exists:users,id',
            'submit_assessment_operator_id' => 'nullable|integer|exists:users,id',
            'job_code_id' => 'required|integer|exists:job_codes,id',
            'appraiser_organization_id' => 'nullable|integer|exists:appraiser_organizations,id',
            'assessment_submit_date' => 'nullable|date',
            'complete_document_date' => 'nullable|date',
            'reference_number' => 'nullable|string',
            'appraiser_organization_has_comment' => 'nullable|boolean',
            'appraiser_organization_comment_date' => 'nullable|date',
            'assessment_result' => 'nullable|in:' . implode(',', ApplyAssessmentConstant::AssessmentResultKey),
            'reason_of_negative' => 'nullable|in:'.implode(',',ApplyAssessmentConstant::reason_of_negative_KEY),
            'assessment_result_date' => 'nullable|date',
            'assessment_score' => 'nullable|in:' . implode(',', ApplyAssessmentConstant::AssessmentScoreKey),
            'score_study_in_aus' => 'nullable',
            'study_by_research' => 'nullable|boolean',

        ];

    }
}
