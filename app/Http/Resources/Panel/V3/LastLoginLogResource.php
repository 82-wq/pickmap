<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LastLoginLogResource extends JsonResource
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
            'user_id' => $this->user_id,
            'user' => !empty($this->user) ? new UserSimpleResource($this->user) : null,
            'ip' => $this->ip,
            'created_at' => !empty($this->created_at) ? Carbon::parse($this->created_at)->format('Y/m/d H:i:s') : null,
            'created_at_jalali' => !empty($this->created_at)
                ? ConvertDateMiladiToJalali(Carbon::parse($this->created_at)->timezone("Asia/Tehran")->format('Y/m/d H:i:s'),'Y/m/d H:i:s')
                : null,
        ];
    }
}
