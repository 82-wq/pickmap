<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionPlanFileResource extends JsonResource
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
            'id' => $this->id,
            'action_plan_id' => $this->action_plan_id,
            'user_id' => $this->user_id,
            'user' => !empty($this->user) ? UserSummeryResource::make($this->user) : null,
            'url' => $this->url,
            'show_url' => $this->show_url,
            'name' => !empty($this->name) ? $this->name : $this->show_url,
            'type' => $this->type,
            'size' => $this->generateFileSize($this->size),
            'created_at' => $this->show_created_at,
            'created_at_jalali' => date_to_jdate($this->show_created_at, true, 'Y/m/d'),
            'created_at_time_jalali' => date_to_jdate($this->created_at, true, 'H:i'),
            'created_at_time' => date_to_jdate($this->created_at, false, 'H:i'),
            'updated_at' => $this->show_updated_at,
        ];
    }

    private function generateFileSize($size)
    {
        $sizeInKb = ((int) $size) / 1024;
        if ($sizeInKb > 1024) {
            $sizeInKb = round((float)($sizeInKb / 1024), 2) . 'mb';
        } else {
            $sizeInKb = round((float)$sizeInKb, 2) . 'kb';
        }
        return $sizeInKb;
    }
}
