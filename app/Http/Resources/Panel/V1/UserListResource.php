<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\UserConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserListResource extends JsonResource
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
            'full_name'                     => $this->full_name,
            'first_name'                    => $this->first_name,
            'last_name'                     => $this->last_name,
            'en_first_name'                 => $this->en_first_name,
            'en_last_name'                  => $this->en_last_name,
            'avatar_url'                    => $this->avatar_url,
        ];
    }
}
