<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use App\Http\Resources\Panel\V3\ApplySummeryResource;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Http\Resources\Panel\V3\VisaSummeryResource;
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

            'job_code_id' => $this->job_code_id,
            'job_code' => !empty($this->job_code) ? [
                'id' => $this->job_code->id,
                'name' => $this->job_code->name,
                'code' => $this->job_code->code,
            ] : null,
            'state_id' => $this->state_id,
            'state' => !empty($this->state) ? [
                'id' => $this->state->id,
                'name' => $this->state->name,
            ] : null,

            'date_of_registration_eoi' => $this->show_date_of_Registration_eoi,

            'subclass' => $this->subclass,

            'first_invitation_date' => $this->show_first_invitation_date,
            'first_invitation_deadline' => $this->show_first_invitation_deadline,
            'state_application_registration_date' => $this->show_state_application_registration_date,
            'receiving_final_invitation_date' => $this->show_receiving_final_invitation_date,
            'lodge_status_of_case' => $this->showLodgeStatus($this->lodge_status_of_case),
            'visa_result' => $this->visa_result,
            'visa_result_translation' => $this->showStatus($this->visa_result),
        ];
    }

    private function showStatus($status){
        if(empty($status)) return null;
        if($status == 'received'){
            return 'ویزا دریافت شد';
        }elseif ($status == 'rejected'){
            return 'ویزا ریجکت شد';
        }else{
            return $status;
        }
    }
    private function showLodgeStatus($status){
        if(empty($status)) return null;
        if($status == 'the_visa_was_lodged'){
            return 'ویزا لاج شد';
        }elseif ($status == 'withdrawal_of_the_applicant'){
            return 'انصراف متقاضی';
        }else{
            return $status;
        }
    }
}
