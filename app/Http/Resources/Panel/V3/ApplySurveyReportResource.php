<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplySurveyReportResource extends JsonResource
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
            'id' => (int)$this->id,
            'user' => !empty($this->user) ? new UserSummeryResource($this->user) : null,
            'operator' => !empty($this->user) ? new UserSummeryResource($this->operator) : null,
            'apply' => $this->apply_id,
            'survey' =>  !empty($this->survey) ? new SurveyResource($this->survey) : null,
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : null,
            'label' => !empty($this->label) ? new LabelSummeryResource($this->label) : null,
        ];
    }
}
