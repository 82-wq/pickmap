<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Models\Label;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionPlanCommentResource extends JsonResource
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
            'id' => (int)$this->id,
            'action_plan_id' => $this->action_plan_id,
            'user_id' => $this->user_id,
            'user' => !empty($this->user) ? new UserSummeryResource($this->user) : null,
            'content' => $this->content,
            'short_content' => shortText($this->content,50),

            'created_at' => $this->show_created_at,
            'created_at_jalali' => $this->show_created_at_jalali,

            'updated_at' => $this->show_updated_at,
            'updated_at_jalali' => $this->show_updated_at_jalali,

            'can_delete' => auth()->id() == $this->user_id ? true : false,

        ];
    }

}
