<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\ApplySimpleResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class BankAccountResource extends JsonResource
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
            'name' => $this->name,
            'account_owner' => $this->account_owner,
            'account_number' => $this->account_number,
            'sheba_number' => $this->sheba_number,
            'cart_number' => $this->cart_number,
            'is_active' => $this->is_active,
        ];
    }
}
