<?php

namespace App\Http\Resources\Application\V3;

use App\Models\InstallmentLog;
use Illuminate\Http\Resources\Json\ResourceCollection;

class InstallmentCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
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
        $data = NULL;
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {

                $LAST_LOG  = InstallmentLog::query()->where(['installment_id' => $item->id])->orderBy('id','DESC')->first();
                $log_description = !empty($LAST_LOG) ? $LAST_LOG->description  : '';
                return [
                    'id'             => $item->id,
                    'visa_name'      => $item->visa->full_name,
                    'full_name'      => $item->full_name,
                    'price'          => (float) $item->price,
                    'gst_percentage' => $item->gst_percentage,
                    'sure_charge' => $item->sure_charge,
                    'total_price'    => $item->show_full_price,
                    'show_full_price'    => $item->show_full_price,
//                    'total_price'    => (float) number_format($item->price + (($item->price * $item->gst_percentage) / 100), 2),
                    'show_unit'      => $item->show_unit,
                    'payment_step'   => $item->payment_step,
                    'invoice_step'   => $item->invoice_step,
                    'status'         => $item->status,
                    'show_status'    => $item->show_status,
                    'deposit_id'    => $item->deposit_id,
                    'description'    => !empty($log_description) ? $log_description :'', // last log description
                    'last_log' => !empty($LAST_LOG) ? $LAST_LOG : NULL,
                ];
            });
        }
        return $data;
    }
}
