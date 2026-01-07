<?php

namespace App\Http\Resources\Application\V3;

use App\Models\Country;
use App\Models\User;
use App\Traits\UserModelHelpers;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserCompleteResource extends JsonResource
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

        $response = [
            'id'                            => $this->id,
            'country'                       => new CountryResource($this->country),
            'state'                         => new StateResource($this->state),
            'city'                          => new CityResource($this->city),
            'residence_status'              => $this->residence_status,
            'residence_status_tr'           => __($this->residence_status),
            'full_name'                     => $this->full_name,
            'first_name'                    => $this->first_name,
            'last_name'                     => $this->last_name,
            'en_first_name'                 => $this->en_first_name,
            'en_last_name'                  => $this->en_last_name,
            'gender'                        => $this->gender,
            'birth_date'                    => $this->convertDates($this->birth_date),
            'is_death'                      => HandleBooleanForResource($this->is_death),
            'death_date'                    => $this->convertDates($this->death_date),
            'avatar_url'                    => $this->avatar_url,
            'national_code'                 => $this->national_code,
            'passport_number'               => $this->passport_number,
            'passport_expired_at'           => $this->convertDates($this->passport_expired_at),
            'country_code'                  => $this->country_code,
            'mobile'                        => $this->mobile,
            'email'                         => $this->email,
            'relation_state'                => $this->show_relation_state,
            'married_at'                    => $this->convertDates($this->married_at),
            'divorced_at'                   => $this->convertDates($this->divorced_at),
            'children_number'               => $this->children_number,
            'education_last_certificate'    => $this->education_last_certificate,
            'education_status'              => $this->education_status,
            'work_experience_status'        => $this->work_experience_status,
            'language_certificate_status'   => $this->language_certificate_status,
            'gap_status'                    => $this->gap_status,
            'auth_status'                   => $this->auth_status,
            'client_note'                   => $this->client_note,
            'is_final_work_experience_show' => $this->loadCount('workExperiencesScenario')->work_experiences_scenario_count > 0,
            'is_gap_show'                   => $this->loadCount('gaps')->gaps_count > 0,
            'badge_count'                   => $badgeCount,
            'military'                      => UserMilitaryResource::make($this->userMilitary),
            'medias'                        => UserMediaResource::collection($this->userMedias()->whereNull('apply_id')->get()),
        ];

        $response = $this->addOldPassport($response);


        return $response;
    }

    public function addOldPassport(array $response)
    {
        $response = array_merge($response,['old_passport_is_active'=>false]);
        if ($this->old_passport_is_active == 1)
        {
            $country = Country::query()->find($this->old_passport_country_id);
            $response = array_merge($response,[
                'old_passport_is_active'        => true,
                'old_passport_country'          => $country ? new CountryResource($country) : null,
                'old_passport_number'           => $this->old_passport_number,
                'old_passport_first_name'       => $this->old_passport_first_name,
                'old_passport_last_name'        => $this->old_passport_last_name,
                'old_passport_created_at'       => $this->old_passport_created_at,
                'old_passport_expired_at'       => $this->old_passport_expired_at,
            ]);
        }

        return $response;
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }
}
