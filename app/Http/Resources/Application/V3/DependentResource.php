<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class DependentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' 		 		=> $this->id,
            'relative' 		 		=> $this->relative,
            'first_name' 		 	=> $this->first_name,
            'last_name' 		 	=> $this->last_name,
            'passport_number' 		=> $this->passport_number,
            'date_of_birth' 		=> $this->date_of_birth,
            'date_of_death' 		=> $this->date_of_death,
            'residence_address' 	=> $this->residence_address,
            'phone_number' 		 	=> $this->phone_number,
            'email' 		 		=> $this->email,
            'is_alive'              => $this->is_alive,
            'created_at'            => $this->created_at,

            'country_of_birth'   	=> new CountryResource($this->countryOfBirth),
            'state_of_birth'     	=> new StateResource($this->stateOfBirth),
            'city_of_birth'      	=> new CityResource($this->cityOfBirth),
            'country_of_residence'  => new CountryResource($this->countryOfResidence),
            'state_of_residence'    => new StateResource($this->stateOfResidence),
            'city_of_residence'     => new CityResource($this->cityOfResidence),



        ];
    }
}
