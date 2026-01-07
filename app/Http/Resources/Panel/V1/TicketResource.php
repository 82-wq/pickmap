<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray($request)
    {
        $firstName = $this->apply->user->first_name;
        $lastName = $this->apply->user->last_name;
        $priorityText = 'معمولی';
        if ($this->priority == 'medium')
            $priorityText = 'متوسط';
        elseif ($this->priority == 'high')
            $priorityText = 'مهم';

        return [
            'id'        => $this->id,
            'full_name' => "{$firstName} {$lastName}",
            'priority'  => $this->priority,
            'body'      => $this->body,
            'is_seen_admin' => $this->is_seen_admin,
            'subject_text' => $this->subject_text,
            'subject_id' => $this->subject->id,
            'subject_name' => $this->subject->name,
            'priority_text' => $priorityText
        ];
    }

}
