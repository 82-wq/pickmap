<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ReservationCollection extends ResourceCollection
{

    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }


    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
     *
     * @return array
     */

    protected $first_gift_wallet, $gift_wallet;

    public function GiftWallet($first_gift_wallet, $gift_wallet)
    {
        $this->first_gift_wallet = $first_gift_wallet;
        $this->gift_wallet = $gift_wallet;
        return $this;
    }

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
                return [
                    'id'               => $item->id,
                    'service_name'     => !empty($item->service) ? $item->service->name : NULL,
                    'max_amount'       => $item->max_amount,
                    'unit'             => $item->unit,
                    'show_unit'        => $item->show_unit,
                    'original_price'   => $item->original_price,
                    'discount_percent' => $item->discount_percent,
                    'discount_price'   => $item->original_price - $item->price_paid,
                    'price_paid'       => $item->price_paid,
                    'show_unit_price'  => $item->show_unit_price,
                    'description'      => $item->service->description,
                    'created_at'       => !empty($item->created_at) ? changeDateFormat($item->created_at, 'Y-m-d') : NULL,
                    'updated_at'       => !empty($item->updated_at) ? changeDateFormat($item->updated_at, 'Y-m-d') : NULL,
                ];
            });
        }
        return [
            'data' => [
                'first_gift_wallet' => $this->first_gift_wallet,
                'gift_wallet'       => $this->gift_wallet,
                'show_unit_price'   => ' AUD',
                'list'              => $data
            ]
        ];
    }
}
