<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\UserConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'id'                            => $this->id,
            'auth_status'                   => $this->auth_status,
            'client_note'                   => $this->client_note,
            'system_note'                   => $this->system_note,
            'full_name'                     => $this->full_name,
            'first_name'                    => $this->first_name,
            'last_name'                     => $this->last_name,
            'en_first_name'                 => $this->en_first_name,
            'en_last_name'                  => $this->en_last_name,
            'children_number'               => $this->children_number,
            'avatar_url'                    => $this->avatar_url,
            'email'                         => $this->email,
            'email_two'                     => $this->email_two,
            'national_code'                 => $this->national_code,
            'passport_number'               => $this->passport_number,
            'country_code'                  => $this->country_code,
            'mobile'                        => $this->mobile,
            'mobile_two'                    => $this->mobile_two,
            'gender'                        => $this->gender,
            'passport_expired_at'           => $this->show_passport_expired_at,
            'passport_expired_at_jalali'    => date_to_jdate($this->passport_expired_at,false),
            'birth_date'                    => $this->show_birth_date,
            'birth_date_jalali'             => date_to_jdate($this->birth_date,false),
            'is_death'                      => HandleBooleanForResource($this->is_death),
            'death_date'                    => $this->show_death_date,
            'death_date_jalali'             => date_to_jdate($this->death_date,false),
            'relation_state'                => $this->show_relation_state,
            'married_at'                    => $this->show_married_at,
            'married_at_jalali'             => date_to_jdate($this->married_at,false),
            'divorced_at'                   => $this->show_divorced_at,
            'divorced_at_jalali'            => date_to_jdate($this->divorced_at,false),
            'is_education_force'            => $this->is_education_force,
            'is_language_certificate_force' => $this->is_language_certificate_force,
            'is_work_experience_force'      => $this->is_work_experience_force,
            'education_last_certificate'    => $this->education_last_dertificate,
            'language_certificate_status'   => $this->language_certificate_status,
            'work_experience_status'        => $this->work_experience_status,
            'gap_status'                    => $this->gap_status,
            'education_status'              => $this->education_status,
            'country'                       => new CountryResource($this->country),
            'state'                         => new StateResource($this->state),
            'city'                          => new CityResource($this->city),
            'date_format'                   => $this->date_format,
            'applies'                       => ApplySimpleResource::collection($this->applies),
            'status'                        => $this->status,
            'lang'                          => $this->lang,
            'full_partner_name'             => $this->full_partner_name,
            'children_names'                => $this->children_names,
            'description'                   => $this->description,
            'updated_at'                    => $this->show_updated_at,
            'user_changes_count'            => $this->user_changes_count,
            'australian_families_count'     => $this->australian_families_count,

            'old_passport_is_active'  => $this->old_passport_is_active,
            'old_passport_number'  => $this->old_passport_number,
            'old_passport_country_id'  => $this->old_passport_country_id,
            'old_passport_first_name'  => $this->old_passport_first_name,
            'old_passport_last_name'  => $this->old_passport_last_name,
            'old_passport_created_at'  => $this->old_passport_created_at,
            'old_passport_expired_at' => $this->old_passport_expired_at,

            'residence_status' => $this->residence_status?:0,

            'uph' =>  auth()->user()->can('user_show_password') ? $this->uph : '',

            'military'                      => UserMilitaryResource::make($this->whenLoaded('userMilitary')),
            'medias'                        => UserMediaResource::collection($this->whenLoaded('userMedias')),
            'mediasArchive'                 => UserMediaArchiveResource::collection($this->whenLoaded('userMediasArchive'))
        ];
    }
}
