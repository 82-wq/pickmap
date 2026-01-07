<?php

namespace App\Http\Resources\Panel\V1;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyFamilyResource extends JsonResource
{
    public $active_family_id = [];

    public function ActiveFamilyId($apply_family_ids)
    {
        $this->active_family_id = $apply_family_ids;
        return $this;
    }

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
        //        dd($this);
        $result = [];
        if (!empty($this)) {
            $result[] = $this->checkUserInApply($this);
        }
        if (!empty($this->father)) {
            $result[] = $this->checkUserInApply($this->father, "father");
        }
        if (!empty($this->mother)) {
            $result[] = $this->checkUserInApply($this->mother, "mother");
        }
        if (!empty($this->partner)) {
            $result[] = $this->checkUserInApply($this->partner, "partner");
        }
        if (!empty($this->children[0])) {
            foreach ($this->children as $child) {
                $result[] = $this->checkUserInApply($child, "child");
            }
        }
        return $result;
    }

    public function checkUserInApply($user, $type = '')
    {
        $is_in_apply = false;

        if (in_array($user->id, $this->active_family_id)) {
            $is_in_apply = true;
        }
        return [
            'id'                         => $user->id,
            'full_name'                  => $user->full_name,
            'avatar_url'                 => $user->avatar_url,
            'relation_state'             => $user->show_relation_state,
            'education_last_certificate' => __($user->education_last_certificate),
            'age'                        => !empty($user->birth_date) ? $this->age($user->birth_date) : "",
            'type'                       => __($type),
            'language_check_level_date'  => $user->show_language_check_level_date,
            'language_check_level'  => $user->language_check_level,
            'language_level_list'  => \App\Constants\LanguageCertificateConstant::LEVELS,
            'is_in_apply'                => $is_in_apply,
            'language_certificates'      => LanguageCertificateSimpleResource::collection($user->languageCertificates),

        ];
    }


    public function age($date)
    {
        $age = "";
        $carbon = Carbon::parse($date)->diff(\Carbon\Carbon::now());
        if (!empty($carbon->y)) {
            $age .= $carbon->y . ' ' . __("Years") . ' ';
        }
        if (!empty($carbon->m)) {
            $age .= $carbon->m . ' ' . __("Months") . ' ';
        }
        if (!empty($carbon->d)) {
            $age .= $carbon->d . ' ' . __("Days") . ' ';
        }
        return $age;
    }

}
