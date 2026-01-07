<?php

namespace App\Http\Resources\Application\V3;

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
            'full_relation' => __($this->relation),
            'first_name'    => $this->first_name,
            'last_name'     => $this->last_name,
            'birth_date'    => date("Y-m-d", strtotime($this->birth_date)),
            'birth_country' => new CountryResource($this->birthCountry),
            'birth_state'   => new StateResource($this->birthState),
            'birth_city'    => new CityResource($this->birthCity),
            'state'         => new StateResource($this->state),
            'city'          => new CityResource($this->city),
            'address'       => $this->address,
            'phone'         => $this->phone,
            'email'         => $this->email,
            'postal_code'=> $this->postal_code,
            'employed' => $this->employed,
            'job_address' => $this->job_address,
            'job_title' => $this->job_title,
            'job_state_id' => $this->job_state_id,
            'job_state' => new StateResource($this->jobState),
            'job_city_id' => $this->job_city_id,
            'job_city' => new CityResource($this->jobCity),
            'job_postal_code' => $this->job_postal_code,            
        ];
    }
}
