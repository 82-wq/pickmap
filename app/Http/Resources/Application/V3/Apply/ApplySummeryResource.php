<?php

namespace App\Http\Resources\Application\V3\Apply;

use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Http\Resources\Application\V3\Visa\VisaSummeryResource;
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
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : null,
            'status' => $this->status,
            'status_fa' => $this->status_fa,
            'show_case_number' => $this->show_case_number,
            'operator' => !empty($this->operator) ? new UserSummeryResource($this->operator) : null,
        ];
    }
}
