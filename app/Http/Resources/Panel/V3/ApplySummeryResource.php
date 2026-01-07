<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplySummeryResource extends JsonResource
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
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'user_id' => (int) $this->user_id,
            'visa_id' => (int) $this->visa_id,
            'file_number' => $this->file_number,
            'is_active' => $this->is_active,
            'user' => !empty($this->user) ? new UserSummeryResource($this->user) : null,
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : null,
            'status' => $this->status,
            'status_fa' => $this->status_fa,
            'stopped_by_finance' => (boolean) $this->stopped_by_finance,
            'show_case_number' => $this->show_case_number,
        ];
    }
}
