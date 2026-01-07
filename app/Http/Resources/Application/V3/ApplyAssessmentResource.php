<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Application\V3\User\UserSummeryResource;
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
            'job_code_id' => $this->job_code_id,
            'job_code' => !empty($this->job_code) ? [
                'id' => $this->job_code->id,
                'code' => $this->job_code->code,
                'name' => $this->job_code->name
            ] : null,
            'appraiser_organization_id' => $this->appraiser_organization_id,
            'appraiser_organization' => !empty($this->appraiser_organization) ? [
                    'id' => $this->appraiser_organization->id,
                    'name' => $this->appraiser_organization->name,
                    'code' => $this->appraiser_organization->code,
                ]: null,
            'assessment_submit_date' => $this->show_assessment_submit_date,
            'complete_document_date' => $this->show_complete_document_date,
            'appraiser_organization_comment_date' => $this->show_appraiser_organization_comment_date,
            'assessment_result' => $this->assessment_result,
            'assessment_result_translation' => __($this->assessment_result),
            'assessment_result_date' => $this->show_assessment_result_date,
        ];
    }
}
