<?php

namespace App\Http\Resources\Application\V3\Tickets;

use App\Constants\TicketConstant;
use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V3\TicketMessageFileResource;
use App\Models\Ticket;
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
        $arr_rep = ['&nbsp;','&lt;a&nbsp;','&lt;a','&n','&','&nb','&nbs','&l','&lt','&lt;','class','class=','=','c','cl','cla','clas'];
        $ticket = Ticket::query()->where(['id'=>$this->ticket_id])->first();
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'ticket_id' => $this->ticket_id,
            'ticket' => !empty($ticket) ?
                [
                    'client_can_send_file' => (boolean) $ticket->client_can_send_file,
                ]
                : null,
            'user' => !empty($this->user) ? new UserSimpleResource($this->user) : NULL,
            'apply' => [
                'operator' => !empty($ticket->apply->operator) ? new UserSimpleResource($ticket->apply->operator) : NULL,
            ],
            'role' => $this->role,
//            'content' => $this->content,
            'content' => nl2br($this->content),
            'type' => TicketConstant::TicketMessageType_Text,
            'short_content' => str_replace($arr_rep,'',shortText($this->content, 45)),
            'is_read' => $this->is_read,

            'created_at' => $this->show_created_at,
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'created_at_time_jalali' => date_to_jdate($this->show_created_at, true, 'H:i'),
            'created_at_time' => date_to_jdate($this->show_created_at, false, 'H:i'),
            'updated_at' => $this->show_updated_at,
            'files' => !empty($this->files) ? TicketMessageFileResource::collection($this->files) : null,
        ];
    }
}
