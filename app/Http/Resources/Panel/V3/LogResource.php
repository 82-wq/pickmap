<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LogResource extends JsonResource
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
            'description' => $this->description,
            'subject_type' => $this->subject_type,
            'subject_id' => $this->subject_id,
            'subject' => !empty($this->subject) ? $this->subject : null,
            'causer_id' => $this->causer_id,
            'causer' => !empty($this->causer) ? new UserSummeryResource($this->causer) : null,
            'properties' => json_decode($this->properties,true),
            'created_at' => !empty($this->created_at) ? Carbon::parse($this->created_at)->format('Y/m/d H:i:s') : null,
            'created_at_jalali' => !empty($this->created_at)
                ? ConvertDateMiladiToJalali(Carbon::parse($this->created_at)->timezone("Asia/Tehran")->format('Y/m/d H:i:s'),'Y/m/d H:i:s')
                : null,
        ];
    }
}
