<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketMessageResource extends JsonResource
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
            'ticket_id' => $this->ticket_id,
            'user' => !empty($this->user) ? new UserSimpleResource($this->user) : NULL,
            'role' => $this->role,
            'content' => $this->content,
            'short_content' => shortText($this->content,50),
            'is_read' => $this->is_read,
            'created_at' => $this->show_created_at,
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'created_at_time_jalali' => date_to_jdate($this->show_created_at, true, 'H:i:s'),
            'created_at_time' => date_to_jdate($this->show_created_at, false, 'H:i'),
            'updated_at' => $this->show_updated_at,
            'files' => !empty($this->files) ? TicketMessageFileResource::collection($this->files) : null,
            'link' => $this->link,
        ];
    }
}
