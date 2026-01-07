<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ActionPlanResource extends JsonResource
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
        $descriptionNoTag = $this->description ? strip_tags($this->description) : '';

        return [
            'id'    => $this->id,
            'type'    => $this->type?:'',
            'tags'    => $this->tags,
            'file'    => $this->file,
            'file_url'    => $this->file_url,
            'apply'    =>  !empty($this->apply) ? new ApplySimpleResource($this->apply) : NULL,
            'client'    => !empty($this->client) ? new UserSimpleResource($this->client) : NULL,
            'completer'    => !empty($this->completer) ? new UserSimpleResource($this->completer) : NULL,
            'rejecter'    => !empty($this->rejecter) ? new UserSimpleResource($this->rejecter) : NULL,
            'creator'    => !empty($this->creator) ? new UserSimpleResource($this->creator) : NULL,
            'users'    => $this->usersPivotDate($this->users),
            'description'    => $this->description,
            'descriptionNoTag'    => strlen($descriptionNoTag) > 70 ? mb_substr($descriptionNoTag,0,70).'[...]' : $descriptionNoTag,
            'priority'    => $this->priority,
            'permission'    => [
                'action' => $this->actionPermission(),
                'comment' => $this->commentAndCompletePermission(),
                'complete' => $this->commentAndCompletePermission()
            ],
            'notifications'    => $this->whenLoaded('notifications'),
            'action_plan_status'    => $this->action_plan_status,
            'deadline_date'    => $this->deadline_date,
            'show_deadline_date'    => $this->show_deadline_date,
            'show_completed_at'    => $this->show_completed_at,
            'show_created_at'    => $this->show_created_at,
            'show_updated_at'    => $this->show_updated_at,
            'show_rejected_at'    => $this->show_rejected_at,
        ];
    }

    // check can update/delete action plan
    private function actionPermission() {
        $user = auth()->user();
        if(in_array('superAdmin', $user->roles->pluck('name')->toArray())) {
            return true;
        } else if($this->creator_id === $user->id) {
            return true;
        } else {
            return false;
        }
    }

    // check can store/update comment & store/update completed
    private function commentAndCompletePermission() {
        $user = auth()->user();
        $usersId = $this->users()->pluck('user_id')->toArray();
        return in_array($user->id, $usersId);
    }

    // change users pivot date format
    private function usersPivotDate ($users) {
        $UserCustomFormat = UserCustomFormat() . ' - H:i';
        foreach ($users as $user) {
            $user->pivot->show_created_at = changeDateFormat($user->pivot->created_at, $UserCustomFormat);
            $user->pivot->show_updated_at = changeDateFormat($user->pivot->updated_at, $UserCustomFormat);
        }
        return $users;
    }

}
