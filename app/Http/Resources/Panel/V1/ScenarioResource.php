<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ScenarioResource extends JsonResource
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
            'age'                        => $this->age,
            'single'                     => $this->single,
            'education'                  => $this->education,
            'language_certificate'       => $this->language_certificate,
            'work_experience'            => $this->work_experience,
            'naati'                      => $this->naati,
            'partner'                    => $this->partner,
            'final_work_experience_code' => $this->final_work_experience_code,
            'appraiser_organization'     => $this->appraiser_organization,
            'course_title'     => $this->course_title,
            'description'                => $this->description,
            'is_partner_has_assessment'                => $this->is_partner_has_assessment,
            'reference_number'                => $this->reference_number,
        ];
    }

}
