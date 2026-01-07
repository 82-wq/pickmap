<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class MigrationAgentCommentResource extends JsonResource
{
    public function with($request)
    {
        return ['status' => 'success', 'message' => 'عملیات دریافت اطلاعات انجام شد',];
    }

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'business_information_id' => $this->business_information_id,
            'subject' => $this->subject,
            'subject_short' => shortText($this->subject,50),
            'department' => $this->department,
            'time' => $this->time,
            'creator_id' => $this->creator_id,
            'creator' => !empty($this->creator) ? new UserSimpleResource($this->creator) : null,
            'using_date' => $this->show_using_date,
        ];
    }
}
