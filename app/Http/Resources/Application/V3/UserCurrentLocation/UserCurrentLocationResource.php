<?php

namespace App\Http\Resources\Application\V3\UserCurrentLocation;

use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Http\Resources\Panel\V3\SurveyResource;
use App\Models\ApplySurvey;
use App\Models\Survey;
use Illuminate\Http\Resources\Json\JsonResource;

class UserCurrentLocationResource extends JsonResource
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
            'country' => !empty($this->country) ? $this->country->name : NULL,
            'state' => !empty($this->state) ? $this->state->name : NULL,
            'city' => !empty($this->city) ? $this->city->name : NULL,
            'visa' => !empty($this->visa) ? $this->visa->name : NULL,
            'is_expired' => (boolean)$this->is_expired,
        ];
    }
}
