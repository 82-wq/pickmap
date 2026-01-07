<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\UserConstant;
use App\Http\Resources\Panel\V3\UserMediaResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class UserIdentifyInformationResource extends JsonResource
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
            'id' => (int)$this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'en_first_name' => $this->en_first_name,
            'en_last_name' => $this->en_last_name,
            'email' => $this->email,
            'email_two' => $this->email_two,
            'is_national_code_active' => (boolean)$this->is_national_code_active,
            'national_code' => $this->national_code,
            'uph' => $this->uph,
            'passport_number' => $this->passport_number,
            'passport_expired_at' => $this->show_passport_expired_at,
            'relation_state' => $this->relation_state,
            'relation_state_translation' => __($this->relation_state),
            'relation_state_list' => $this->generateRelationStateList(),
            'birth_date' => $this->show_birth_date,
            'married_at' => $this->show_married_at,
            'divorced_at' => $this->show_divorced_at,
            'death_date' => $this->show_death_date,
            'children_number' => $this->children_number,
            'gender' => $this->gender,
            'gender_translation' => __($this->gender),
            'gender_list' => $this->generateGenderList(),
            'is_death' => $this->is_death,
            'country_code' => $this->country_code,
            'mobile' => $this->mobile,
            'mobile_two' => $this->mobile_two,
            'residence_status' => $this->residence_status,
            'residence_status_translation' => __($this->residence_status),
            'residence_status_list' => $this->generateResidenceStatusList(),
            'country_id' => $this->country_id, //کشور محل تولد
            'country' => !empty($this->country) ? new CountrySummeryResource($this->country) : null,
            'state_id' => $this->state_id, // استان محل تولد
            'state' => !empty($this->state) ? new StateSummeryResource($this->state) : null,
            'city_id' => $this->city_id, // شهر محل تولد
            'city' => !empty($this->city) ? new CitySummeryResource($this->city) : null,
            'lang' => $this->lang,
            'lang_translation' => __($this->lang),
            'lang_list' => $this->generateLangList(),
            'status' => $this->status,
            'status_translation' => __($this->status),
            'status_list' => $this->generateStatusList(),
            'description' => $this->description,
            'auth_status' => $this->auth_status,
            'auth_status_translation' => __($this->auth_status),
            'auth_status_list' => $this->generateAuthStatusList(),
            'medias' => !empty($this->userMedias) ? UserMediaResource::collection($this->userMedias) : null,
            'mediasArchive' => !empty($this->userMedias) ? UserMediaArchiveResource::collection($this->userMediasArchive) : null,
        ];
    }


    private function generateRelationStateList()
    {
        $arr = [];
        if (!empty(UserConstant::RELATION_STATES_KEY)) {
            foreach (UserConstant::RELATION_STATES_KEY as $relationState) {
                $arr[] = ['value' => $relationState, 'label' => __($relationState)];
            }
        }
        return $arr;
    }

    private function generateGenderList()
    {
        $arr = [];
        if (!empty(UserConstant::GENDERS)) {
            foreach (UserConstant::GENDERS as $GENDERS) {
                $arr[] = ['value' => $GENDERS, 'label' => __($GENDERS)];
            }
        }
        return $arr;
    }

    private function generateStatusList()
    {
        $arr = [];
        if (!empty(UserConstant::STATUSES)) {
            foreach (UserConstant::STATUSES as $STATUSES) {
                $arr[] = ['value' => $STATUSES, 'label' => __($STATUSES)];
            }
        }
        return $arr;
    }

    private function generateResidenceStatusList()
    {
        $arr = [];
        if (!empty(UserConstant::RESIDENCE_STATUS)) {
            foreach (UserConstant::RESIDENCE_STATUS as $RESIDENCE_STATUS) {
                $arr[] = ['value' => $RESIDENCE_STATUS, 'label' => __($RESIDENCE_STATUS)];
            }
        }
        return $arr;
    }

    private function generateLangList()
    {
        $arr = [];
        foreach (['fa','en'] as $lng) {
            $arr[] = ['value' => $lng, 'label' => __($lng)];
        }
        return $arr;
    }

    private function generateAuthStatusList()
    {
        $arr = [];
        if (!empty(UserConstant::STATUS_OF_AUTH)) {
            foreach (UserConstant::STATUS_OF_AUTH as $STATUS_OF_AUTH) {
                $arr[] = ['value' => $STATUS_OF_AUTH, 'label' => __($STATUS_OF_AUTH)];
            }
        }
        return $arr;
    }
}
