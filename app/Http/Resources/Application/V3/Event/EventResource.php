<?php

namespace App\Http\Resources\Application\V3\Event;

use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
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
            'is_for_visa' => (boolean) $this->is_for_visa,
            'is_active' => (boolean) $this->is_active,
            'name' => $this->name,
            'description' => $this->description,
            'description_short' => shortText($this->description,50),
            'start_date' => $this->show_start_date,
            'start_date_jalali' => $this->start_date_jalali,
            'end_date' => $this->show_end_date,
            'end_date_jalali' => $this->end_date_jalali,
            'day' => $this->day,
            'start_time_ir' => $this->start_time_ir,
            'end_time_ir' => $this->end_time_ir,
            'start_time_aud' => $this->start_time_aud,
            'end_time_aud' => $this->end_time_aud,
            'link' => $this->link,
            'event_register' => $this->eventRegister->count(),
        ];
    }
}
