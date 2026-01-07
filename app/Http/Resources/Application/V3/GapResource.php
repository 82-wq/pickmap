<?php

namespace App\Http\Resources\Application\V3;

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
            'from_date'    => $this->convertDates($this->from_date),
            'to_date'      => $this->convertDates($this->to_date),
            'is_until_now' => HandleBooleanForResource($this->is_until_now),
            'description'  => $this->description,
            'medias'       => UserMediaResource::collection($this->whenLoaded('userMedias'))
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }

}
