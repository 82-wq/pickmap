<?php

namespace App\Http\Resources\Panel\V3;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrencyPriceResource extends JsonResource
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
            'user' => !empty($this->user) ? new UserSummeryResource($this->user) : null,
            'price' => $this->price,
            'price_number_format' => number_format($this->price),
            'created_at' => $this->show_created_at,
            'created_at_jalali' => !empty($this->created_at) ? ConvertDateMiladiToJalali(Carbon::parse($this->created_at)->timezone("Asia/Tehran")->format('Y/m/d H:i:s'),'Y/m/d H:i') : null,
            'updated_at' => $this->show_updated_at,
            'user_access' => [
                'edit' => auth()->user()->id == $this->user_id ? true : false,
            ]
        ];
    }
}
