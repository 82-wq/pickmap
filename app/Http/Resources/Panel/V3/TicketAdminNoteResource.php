<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketAdminNoteResource extends JsonResource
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
            'id'                       => $this->id,
            'user_id'                  => $this->user_id,
            'ticket_id'                  => $this->ticket_id,
            'user'                     => !empty($this->user) ? new UserSimpleResource($this->user) : NULL,
            'content'               => $this->content,
            'created_at'               => $this->show_created_at,
            'created_at_jalali'        => date_to_jdate($this->show_created_at,true,'Y/m/d'),
            'created_at_time_jalali'  => date_to_jdate($this->created_at,true,'H:i'),
            'created_at_time'  => date_to_jdate($this->created_at,false,'H:i'),
            'updated_at'               => $this->show_updated_at,
        ];
    }
}
