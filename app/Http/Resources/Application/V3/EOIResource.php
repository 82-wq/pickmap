<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Application\V3\Apply\ApplySummeryResource;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Http\Resources\Application\V3\Visa\VisaSummeryResource;
use App\Http\Resources\Panel\V3\JobCodeResource;
use App\Http\Resources\Panel\V3\StateSummeryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class EOIResource extends JsonResource
{
    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }


    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }


    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'type' => $this->type,
            'subclass' => (string) $this->subclass,
            'created_at' => (string) $this->show_created_at,
            'updated_at' => (string) $this->show_updated_at,
            'status' => (string) $this->status,
            'status_translation' => __($this->status),
            'invitation_status' => (string) $this->invitation_status,
            'invitation_status_translation' => __($this->invitation_status),
//            'visa_id' => (int) $this->visa_id,
//            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : null,
            'user_id' => (int) $this->user_id,
            'user' => !empty($this->user) ? new UserSummeryResource($this->user) : null,
//            'apply_id' => (int) $this->apply_id,
//            'apply' => !empty($this->apply) ? new ApplySummeryResource($this->apply) : null,
            'job_code_id' => (int) $this->job_code_id,
            'job_code' => !empty($this->jobCode) ? new JobCodeResource($this->jobCode) : null,
            'state_id' => (int) $this->state_id,
            'state' => !empty($this->state) ? new StateSummeryResource($this->state) : null,
            'operator_id' => (int) $this->operator_id,
            'operator' => !empty($this->operator) ? new UserSummeryResource($this->operator) : null,
            'eoi_logs' => !empty($this->eoiLog) ? EOILogResource::collection($this->eoiLog) : null,
            'eoi_last_log' => !empty($this->eoiLastLog) ? new EOILogResource($this->eoiLastLog) : null,
        ];
    }

}
