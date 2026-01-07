<?php

namespace App\Http\Resources\Application\V3\SuccessWay;

use App\Http\Resources\Application\V3\Apply\ApplySummeryResource;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserSuccessWayResource extends JsonResource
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
            'user_id' => $this->user_id,
            'user' => !empty($this->user) ? UserSummeryResource::make($this->user) : null,
            'success_ways_id' => $this->success_ways_id,
            'success_way' => !empty($this->successWay) ? SuccessWayResource::make($this->successWay) : NULL,
            'apply_id' => $this->apply_id,
            'apply' => !empty($this->apply) ? ApplySummeryResource::make($this->apply) : NULL,
            'started_at' => ConvertDateMiladiToJalali($this->started_at,'Y/m/d H:i'),
            'finished_at' => ConvertDateMiladiToJalali($this->finished_at,'Y/m/d H:i'),

            'self_target_id' => $this->self_target_id,
            'self_target' => !empty($this->selfTarget) ? SuccessWayCategoryResource::make($this->selfTarget) : NULL,

            'reward_id' => $this->reward_id,
            'reward' => !empty($this->reward) ? SuccessWayCategoryResource::make($this->reward) : NULL,

            'user_success_way_steps' => !empty($this->userSuccessWayStep) ? UserSuccessWayStepResource::collection($this->userSuccessWayStep) : NULL,
        ];
    }

}
