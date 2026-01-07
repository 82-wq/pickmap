<?php

namespace App\Http\Resources\Application\V3\Tickets;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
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
            'user' => !empty($this->user) ? new UserSimpleResource($this->user) : NULL,
            'apply' => !empty($this->apply) ? new ApplyResource($this->apply) : NULL,
            'subject' => $this->subject,
            'department' => $this->department,
            'department_translate' => __($this->department),
            'priority' => $this->priority,
            'priority_translate' => __($this->priority),
            'ticket_number' => $this->ticket_number,
            'status' => $this->status,
            'status_translate' => __($this->status),
            'last_message' => (new TicketMessageResource($this->LastMessage)),
            'messages_unread' => $this->messagesUnReadForSupport->count(),

            'created_at_main' => $this->created_at,
            'created_at' => $this->show_created_at,
            'created_at_time' => date_to_jdate($this->show_created_at, false, 'H:m'),
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'created_at_time_jalali' => date_to_jdate($this->show_created_at, true, 'H:m'),

            'updated_at_main' => $this->updated_at,
            'updated_at' => $this->show_updated_at,
            'updated_at_time' => date_to_jdate($this->show_updated_at, false, 'H:m'),
            'updated_at_jalali' => date_to_jdate($this->show_updated_at, true, 'Y/m/d'),
            'updated_at_time_jalali' => date_to_jdate($this->show_updated_at, true, 'H:m'),
            'client_can_send_file' => (bool) $this->client_can_send_file,

        ];
    }
}
