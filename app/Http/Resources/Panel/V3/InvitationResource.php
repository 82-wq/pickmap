<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class InvitationResource extends JsonResource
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
            'user' => !empty($this->user) ? new UserSummeryResource($this->user) : NULL,
            'apply' => !empty($this->apply) ? new ApplySummeryResource($this->apply) : NULL,
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : NULL,
            'invitation_operator_id' => $this->invitation_operator_id,
            'invitation_operator' => $this->invitation_operator,

            'apply_operator_id' => $this->apply_operator_id,
            'apply_operator' => $this->apply_operator,

            'job_code_id' => $this->job_code_id,
            'job_code' => $this->job_code,

            'date_of_Registration_eoi' => $this->show_date_of_Registration_eoi,
            'score_eoi' => $this->score_eoi,
            'subclass' => $this->subclass,
            'state_id' => $this->state_id,
            'state' => $this->state,
            'first_invitation_date' => $this->show_first_invitation_date,
            'first_invitation_deadline' => $this->show_first_invitation_deadline,
            'state_application_registration_date' => $this->show_state_application_registration_date,
            'final_invitation_result' => $this->final_invitation_result,
            'receiving_final_invitation_date' => $this->show_receiving_final_invitation_date,
            'lodge_status_of_case' => $this->lodge_status_of_case,
            'lodge_date' => $this->show_lodge_date,

            'visa_result' => $this->visa_result,
            'visa_result_date' => $this->show_visa_result_date,

            'created_at' => $this->show_created_at,
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'updated_at' => $this->show_updated_at,
            'appraiser_organization_has_comment' => (boolean) $this->appraiser_organization_has_comment,
            'appraiser_organization_comment_date' => $this->show_appraiser_organization_comment_date,

            'appraiser_organization_comment_has_deadline_date' => (boolean) $this->appraiser_organization_comment_has_deadline_date,

            'appraiser_organization_comment_deadline_date' => $this->show_appraiser_organization_comment_deadline_date,
        ];
    }
}
