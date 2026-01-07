<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class AustralianFamilyResource extends JsonResource
{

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
            'id'            => $this->id,
            'relation'      => $this->relation,
            'first_name'    => $this->first_name,
            'last_name'     => $this->last_name,
            'birth_date'    => $this->show_birth_date,
            'birth_date_jalali' => date_to_jdate($this->birth_date,false),
            'birth_country' => new CountryResource($this->birthCountry),
            'birth_state'   => new StateResource($this->birthState),
            'birth_city'    => new CityResource($this->birthCity),
            'state'         => new StateResource($this->state),
            'city'          => new CityResource($this->city),
            'address'       => $this->address,
            'phone'         => $this->phone,
            'email'         => $this->email,
        ];
    }
}
