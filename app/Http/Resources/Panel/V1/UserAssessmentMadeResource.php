<?php

namespace App\Http\Resources\Panel\V1;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class UserAssessmentMadeResource extends JsonResource
{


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
            'user' => new UserResource($this->user),
            'assessment_result' => $this->assessment_result,
            'final_course_code' => $this->final_course_code,
            'date_received' => $this->date_received,
            'show_date_received' => $this->show_date_received,
            'date_received_jalali' =>  date_to_jdate($this->date_received,false),
            'description' => $this->description,
            'reference_number' => $this->reference_number,

        ];
    }
}
