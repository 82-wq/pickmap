<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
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
            'id'                     => $this->id,
            'name'                   => $this->name,
            'need_confirm_by_user' => HandleBooleanForResource($this->need_confirm_by_user),
            'mimes'                  => $this->mimes,
            'max_size'               => $this->max_size,
            'type'                   => $this->type,
            'visa'                   => $this->visas,
        ];
    }
}
