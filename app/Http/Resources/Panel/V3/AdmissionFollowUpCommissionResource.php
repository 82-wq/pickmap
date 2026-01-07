<?php

namespace App\Http\Resources\Panel\V3;
use Illuminate\Http\Resources\Json\JsonResource;

class AdmissionFollowUpCommissionResource extends JsonResource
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
            'admission_id' => (int) $this->admission_id,
            'commission_number' => $this->commission_number,
            'send_receipt_by' => $this->send_receipt_by,
            'price' => (int) $this->price,
            'date' => $this->date,
            'date_jalali' => ConvertDateMiladiToJalali($this->date),
            'transaction_number' => $this->commission_number,

            'admission' => !empty($this->admission) ? new AdmissionResource($this->admission) : null,
        ];
    }
}
