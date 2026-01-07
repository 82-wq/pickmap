<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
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
            'id' => (int) $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'en_first_name' => $this->en_first_name,
            'en_last_name' => $this->en_last_name,
            'email' => $this->email,
            'avatar_url' => $this->avatar_url,
            'gender' => $this->gender,
            'gender_translation' => __($this->gender),
            'relation_state' => $this->relation_state,
            'relation_state_translation' => __($this->relation_state),
            'full_name' => $this->full_name,
            'national_code' => $this->national_code,
            'last_activity' => $this->last_activity,
            'roles' => $this->roles->pluck('name'),
        ];
    }
}
