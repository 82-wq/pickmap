<?php

namespace App\Http\Resources\Application\V3\Address;

use App\Http\Resources\Application\V3\CityResource;
use App\Http\Resources\Application\V3\CountryResource;
use App\Http\Resources\Application\V3\StateResource;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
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
            'id'           => $this->id,
            'from_date'    => $this->show_from_date,
            'to_date'      => $this->show_to_date,
            'is_until_now' => (boolean) $this->is_until_now,
            'address'      => $this->address,
            'note'         => $this->note,
            'status'       => $this->status,
            'zip_code'     => $this->zip_code,
            'owner_address_name' => $this->user->full_name,
            'country'      => !empty($this->country) ? new CountryResource($this->country) : null,
            'state'      => !empty($this->state) ? new StateResource($this->state) : null,
            'city'      => !empty($this->city) ? new CityResource($this->city) : null,
        ];
    }

}
