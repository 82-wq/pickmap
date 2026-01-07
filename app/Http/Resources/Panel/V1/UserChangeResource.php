<?php

namespace App\Http\Resources\Panel\V1;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserChangeResource extends JsonResource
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
            'id'          => $this->id,
            'type'        => $this->type,
            'old'         => $this->show_old,
            'new'         => $this->show_new,
            'description' => $this->description,
            'change_at'   => $this->show_change_at,
            'change_at_jalali'   => date_to_jdate($this->change_at,false),
        ];
    }
}
