<?php

namespace App\Http\Resources\Application\V3;

use App\Constants\UserChangeConstant;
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
        if($this->type === UserChangeConstant::BIRTH_DATE){
            $old = date("Y-m-d", strtotime($this->old));
            $new = date("Y-m-d", strtotime($this->new));
        } else {
            $old = $this->old;
            $new = $this->new;
        }

        return [
            'id'          => $this->id,
            'type'        => $this->type,
            'old'         => $old,
            'new'         => $new,
            'description' => $this->description,
            'change_at'   => date("Y-m-d", strtotime($this->change_at)),
        ];
    }
}
