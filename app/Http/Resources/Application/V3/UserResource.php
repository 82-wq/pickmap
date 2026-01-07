<?php

namespace App\Http\Resources\Application\V3;

use App\Traits\UserModelHelpers;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{


    use UserModelHelpers;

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

        $badgeCount = 0;
        $badgeCount += $this->calculateStatusBadge($this->auth_status);
        $badgeCount += $this->calculateStatusBadge($this->education_status);
        $badgeCount += $this->calculateStatusBadge($this->work_experience_status);
        $badgeCount += $this->calculateStatusBadge($this->language_certificate_status);
        $badgeCount += $this->calculateStatusBadge($this->gap_status);

        return [
            'id'                            => $this->id,
            'full_name'                     => $this->full_name,
            'first_name'                    => $this->first_name,
            'last_name'                     => $this->last_name,
            'en_first_name'                 => $this->en_first_name,
            'en_last_name'                  => $this->en_last_name,
            'avatar_url'                    => $this->avatar_url,
            'country_code'                  => $this->country_code,
            'mobile'                        => $this->mobile,
            'email'                         => $this->email,
            'country'                       => new CountryResource($this->country),
            'national_code'                 => $this->national_code,
            'passport_number'               => $this->passport_number,
            'children_number'               => $this->children_number,
            'lang'                          => $this->lang,
            'gender'                        => $this->gender,
            'is_final_work_experience_show' => $this->loadCount('workExperiencesScenario')->work_experiences_scenario_count > 0,
            'is_gap_show'                   => $this->loadCount('gaps')->gaps_count > 0,
            'badge_count'                   => $badgeCount,
        ];
    }

}