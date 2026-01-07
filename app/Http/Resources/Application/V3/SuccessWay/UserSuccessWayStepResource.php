<?php

namespace App\Http\Resources\Application\V3\SuccessWay;

use App\Http\Resources\Application\V3\Apply\ApplySummeryResource;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserSuccessWayStepResource extends JsonResource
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
            'user_success_ways_id' => $this->user_success_ways_id,
//            'user_success_way' => !empty($this->userSuccessWay) ? UserSuccessWayResource::make($this->userSuccessWay) : null,

            'success_way_steps_id' => $this->success_way_steps_id,
            'success_way_step' => !empty($this->successWayStep) ? SuccessWayStepResource::make($this->successWayStep) : null,

            'self_target_id' => $this->self_target_id,
            'self_target_description' => $this->self_target_description,
            'short_self_target_description' => shortText($this->self_target_description,50),
            'self_target' => !empty($this->selfTarget) ? SuccessWayCategoryResource::make($this->selfTarget) : NULL,

            'reward_id' => $this->reward_id,
            'reward' => !empty($this->reward) ? SuccessWayCategoryResource::make($this->reward) : NULL,
            'reward_description' => $this->reward_description,
            'short_reward_description' => shortText($this->reward_description,50),

            'status' => $this->status,
            'status_translation' => __($this->status),

        ];
    }

}
