<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class UserBirthCertificateChangeResource extends JsonResource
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
            'type' => $this->type,
            'old' => $this->show_old,
            'new' => $this->show_new,
            'description' => $this->description,
            'change_at' => $this->show_change_at,
            'change_at_jalali' => !empty($this->change_at) ? date_to_jdate($this->change_at, false) : null,

        ];
    }
}
