<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionPlanTopbarNotificationResource extends JsonResource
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
            'message' => $this->generateMessageByType($this->type),
            'type' => $this->type,
            //'is_read' => $this->is_read,
            'show_created_at' => $this->show_created_at,
            'show_created_at_date_ago' => $this->show_created_at_date_ago,
            'action_plan_id' => $this->action_plan_id,
            'operator' => !empty($this->operator) ? [
                'full_name' => $this->operator->full_name,
                'avatar_url' => $this->operator->avatar_url,
            ] : NULL,
            'actionPlanUser' => !empty($this->actionPlanUser) ? [
                'full_name' => $this->actionPlanUser->full_name,
                'avatar_url' => $this->actionPlanUser->avatar_url,
            ] : NULL,
            'actionPlan' => !empty($this->actionPlan)
                ? [
                    'short_description' => shortText(strip_tags($this->actionPlan->description),50),
                ]
                : NULL,
        ];
    }

    private function generateMessageByType($type) : string{
        $message = '';
        if($type === 'add_user') {
            $message = __('New user added');
        }
        elseif($type === 'remove_user') {
            $message = __('User deleted');
        }
        elseif($type === 'incomplete') {
            $message = __('The action plan started again');
        }
        elseif($type === 'complete') {
            $message = __('The action plan was completed');
        }
        elseif($type === 'comment') {
            $message = __('New comment');
        }
        elseif($type === 'assign_new_file') {
            $message = __('Assign new file');
        }
        elseif($type === 'new_action_plan') {
            $message = __('New action plan');
        }
        return $message;
    }
}
