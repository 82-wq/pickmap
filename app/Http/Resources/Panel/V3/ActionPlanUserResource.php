<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionPlanUserResource extends JsonResource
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
            'avatar_url' => $this->avatar_url,
            'gender' => $this->gender,
            'full_name' => $this->full_name,
            'national_code' => $this->national_code,
            //'notifications' => !empty($this->notifications) ? $this->notifications : null,
        ];
    }

}
