<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\ApplySimpleResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyVisaGrantResource extends JsonResource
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
            'user' => new UserSimpleResource($this->user),
            'apply_id' => $this->apply_id,
            'apply' => new ApplySimpleResource($this->apply),
            'visa_id' => $this->visa_id,
            'visa' => new VisaSimpleResource($this->visa),
            'course' => $this->course,
            'institute' => $this->institute,
            'instituteData' => $this->instituteData,
            'agent' => $this->agent,
            'sub_agent' => $this->sub_agent,
            'start_term' => $this->start_term,
            'start_term_year' => $this->start_term_year,
            'date_of_visa_grant' => $this->show_date_of_visa_grant,
            'date_receipt_coe' => $this->show_date_receipt_coe,
            'reminder_date' => $this->show_reminder_date,
            'date_of_receiving_the_result' => $this->show_date_of_receiving_the_result,
            'date_of_visa_lodgement' => $this->show_date_of_visa_lodgement,
            'deletion_and_addition_date' => $this->show_deletion_and_addition_date,
            'offer_status' => $this->offer_status,
            'offer_status_translate' => __($this->offer_status),
            'followup_status' => $this->followup_status,
            'followup_status_translate' => __($this->followup_status),
            'commission_status' => $this->commission_status,
            'commission_status_translation' => __($this->commission_status),
            'admission_follow_up_commission_count' => $this->admissionFollowUpCommission->count(),
        ];
    }
}
