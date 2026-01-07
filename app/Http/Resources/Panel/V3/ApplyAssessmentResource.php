<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyAssessmentResource extends JsonResource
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
            'user_id' => $this->user_id,
            'apply_id' => $this->apply_id,
            'visa_id' => $this->visa_id,
            'user' => !empty($this->user) ? new UserSimpleResource($this->user) : NULL,
            'apply' => !empty($this->apply) ? new ApplyResource($this->apply) : NULL,
            'visa' => !empty($this->visa) ? new VisaSimpleResource($this->visa) : NULL,

            'apply_assessment_operator_id' => $this->apply_assessment_operator_id,
            'apply_assessment_operator' => !empty($this->apply_assessment_operator_id) ? new UserSimpleResource($this->apply_assessment_operator) : null,

            'submit_assessment_operator_id' => $this->submit_assessment_operator_id,
            'submit_assessment_operator' => !empty($this->submit_assessment_operator_id) ? new UserSimpleResource($this->submit_assessment_operator) : null,

            'job_code_id' => $this->job_code_id,
            'job_code' => $this->job_code,

            'appraiser_organization_id' => $this->appraiser_organization_id,
            'appraiser_organization' => $this->appraiser_organization,

            'assessment_submit_date' => $this->show_assessment_submit_date,
            'complete_document_date' => $this->show_complete_document_date,
            'reference_number' => $this->reference_number,
            'appraiser_organization_has_comment' => $this->appraiser_organization_has_comment,
            'appraiser_organization_comment_date' => $this->show_appraiser_organization_comment_date,
            'assessment_result' => $this->assessment_result,
            'assessment_result_date' => $this->show_assessment_result_date,
            'assessment_score' => $this->assessment_score,
            'reason_of_negative' => $this->reason_of_negative,

            'study_by_research' => $this->study_by_research,

            'score_study_in_aus' => $this->score_study_in_aus,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'apply_assessment_work_experience_scores' => ApplyAssessmentWorkExperienceScoreResource::collection($this->apply_assessment_work_experience_score?:[]),
        ];
    }
}
