<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\UserConstant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserSimpleResource extends JsonResource
{

    protected $main_user;

    public function setMainUser($main_user): UserSimpleResource
    {
        $this->main_user = $main_user;
        return $this;
    }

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
            'id'            => $this->id,
            'full_name'     => $this->full_name,
            'first_name'    => $this->first_name,
            'last_name'     => $this->last_name,
            'en_first_name' => $this->en_first_name,
            'en_last_name'  => $this->en_last_name,
            'avatar_url'    => $this->avatar_url,
            'email'         => $this->email,
            'mobile'        => $this->mobile,
            'country_code'  => $this->country_code,
            'national_code'  => $this->national_code,
            'gender'        => $this->gender,
            'disabled'      => $this->when(!empty($this->main_user), $this->calcDisabled($request, $this)),
        ];
    }

    private function calcDisabled(Request $request, $user)
    {
        if (!$request->has('type') || !in_array($request->type, ['partner', 'child'])) {
            return false;
        }

        if ($user->gender == null){
            return true;
        }

        if ($request->type == 'partner') {
            return !empty($user->partner_id);
        }
        else if ($request->type == 'child' && !empty($main_user)) {
            if ($main_user->gender == UserConstant::MALE) {
                return !empty($user->father_id);
            }
            else if ($main_user->gender == UserConstant::FEMALE) {
                return !empty($user->mother_id);
            }
        }

        return false;
    }
}
