<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Http\Resources\Panel\V3\SurveyResource;
use App\Models\ApplySurvey;
use App\Models\Survey;
use Illuminate\Http\Resources\Json\JsonResource;

class DependentCitizenshipResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
//    public function with($request)
//    {
//        return [
//            'status' => 'success',
//            'message' => 'عملیات دریافت اطلاعات انجام شد',
//        ];
//    }

    public function toArray($request)
    {
        return [
            'country_id' => $this->country_id,
            'country' => !empty($this->country) ? CountryResource::make($this->country) : NULL,
            'id' => $this->id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user_id' => $this->user_id,
            'show_start_date' => $this->show_start_date,
            'show_end_date' => $this->show_end_date,
            'start_date' => $this->start_date,
            'status' => $this->status,
            'status_translation' => __($this->status),


        ];
    }
}
