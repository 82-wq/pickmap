<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class GapResource extends JsonResource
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
            'id'           => $this->id,
            'title'        => $this->title,
            'from_date'    => $this->show_from_date,
            'from_date_jalali'    => date_to_jdate($this->from_date,false),
            'to_date'      => $this->show_to_date,
            'to_date_jalali'      => date_to_jdate($this->to_date, false),
            'is_until_now' => $this->is_until_now,
            'description'  => $this->description,
            'medias'       => UserMediaResource::collection($this->userMedias)
        ];
    }

}
