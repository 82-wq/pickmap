<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class InstallmentResource extends JsonResource
{

    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'               => $this->id,
            'visa_name'        => $this->visa->full_name,
            'full_name'        => $this->full_name,
            'price'            => $this->price,
            'gst_percentage'   => $this->gst_percentage,
            'sure_charge'   => $this->sure_charge,
            'total_price'      => $this->show_full_price,
//            'total_price'      => (float) number_format($this->price + (($this->price * $this->gst_percentage) / 100), 2),
            'show_unit'        => $this->show_unit,
            'payment_step'     => $this->payment_step,
            'invoice_step'     => $this->invoice_step,
            'status'           => $this->status,
            'show_status'      => $this->show_status,
            'installment_logs' => (new InstallmentLogCollection($this->installmentLogs))->LangInfo($this->lang),
        ];
    }
}
