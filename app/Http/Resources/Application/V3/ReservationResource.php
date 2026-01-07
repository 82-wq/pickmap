<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        $sessions = new ReservationSessionCollection($this->reservationSessions);
        $logs = new ReservationLogCollection($this->fileNotes);
        return [
            'id'               => $this->id,
            'service_name'     => !empty($this->service) ? $this->service->name : NULL,
            'link'             => !empty($this->service) ? $this->service->link : NULL,
            'max_amount'       => $this->max_amount,
            'unit'             => $this->unit,
            'show_unit'        => $this->show_unit,
            'original_price'   => $this->original_price,
            'discount_percent' => $this->discount_percent,
            'discount_price'   => $this->original_price - $this->price_paid,
            'price_paid'       => $this->price_paid,
            'show_unit_price'  => $this->show_unit_price,
            'description'      => $this->service->description,
            'created_at'       => changeDateFormat($this->created_at, 'Y-m-d'),
            'updated_at'       => changeDateFormat($this->updated_at, 'Y-m-d'),
            'sessions'         => $sessions,
            'logs'             => $logs,
        ];
    }
}