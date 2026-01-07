<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class UserMediaArchiveResource extends JsonResource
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
            'id'                   => $this->id,
            'document_id'         => $this->document_id,
            'file_url'             => $this->file_url,
            'created_at'           => changeDateFormat($this->created_at, 'Y/m/d'),
            'updated_at'           => changeDateFormat($this->updated_at, 'Y/m/d'),
            'created_at_jalali'    => $this->created_at? date_to_jdate($this->created_at,false) : '',
            'updated_at_jalali'    => $this->updated_at? date_to_jdate($this->updated_at,false) : '',
        ];
    }
}
