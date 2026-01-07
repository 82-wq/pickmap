<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\ApplySimpleResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class InstallmentCashResource extends JsonResource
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
            'installment_id' => $this->installment_id,
            'recipient_user_id' => $this->recipient_user_id,
            'receive_jalali_date' => $this->receive_jalali_date,
            'receive_miladi_date' => $this->receive_miladi_date,
            'show_receive_miladi_date' => $this->show_receive_miladi_date,
            'amount_unit_receive' => $this->amount_unit_receive,
            'amount_unit_receive_translation' => __($this->amount_unit_receive),
            'amount_dollar' => $this->amount_dollar?:'',
            'amount_dollar_aud' => $this->amount_dollar_aud?:'',
            'amount_rial' => $this->amount_rial?:'',
            'description' => $this->description?:'',
            'recipient_user' => !empty($this->recipientUser) ? new UserSimpleResource($this->recipientUser) : null,
        ];
    }
}
