<?php

namespace App\Http\Resources\Application\V3\Tickets;

use App\Http\Resources\Application\V3\Visa\VisaSummeryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketMessageSearchResource extends JsonResource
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
        return [
            'id' => $this->id,
            'ticket_id' => $this->ticket_id,
            'ticket' => !empty($this->ticket) ?
                [
                    'id' => $this->ticket->id,
                    'subject' => $this->ticket->subject,
                    'status' => $this->ticket->status,
                    'status_translation' => __($this->ticket->status),
                    'visa' => !empty($this->ticket->apply->visa)
                        ? VisaSummeryResource::make($this->ticket->apply->visa)
                        : null,
                ]
                : null,
            'content' => nl2br($this->content),
            'short_content' => str_replace($arr_rep,'',shortText($this->content, 45)),
            'created_at' => $this->show_created_at,
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'created_at_time_jalali' => date_to_jdate($this->show_created_at, true, 'H:i'),
            'created_at_time' => date_to_jdate($this->show_created_at, false, 'H:i'),
            'updated_at' => $this->show_updated_at,
        ];
    }
}
