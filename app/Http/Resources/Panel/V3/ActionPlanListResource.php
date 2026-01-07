<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class ActionPlanListResource extends JsonResource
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
            'id'    => $this->id,
            'type'    => $this->type,
            'type_translation'    => __($this->type),
            // پرونده انتخاب شده
            'apply'    =>  !empty($this->apply) ? ApplySummeryResource::make($this->apply) : NULL,
            // کلاینت
            'client'    => !empty($this->client) ? new UserSummeryResource($this->client) : NULL,
            // ایجاد کننده تسک
            'creator'    => !empty($this->creator) ? new UserSummeryResource($this->creator) : NULL,
            //انجام دهندگان
            'users' => !empty($this->users) ? ActionPlanUserResource::collection($this->users) : NULL,

            'short_description'    => shortText(strip_tags($this->description),50),
            'priority'    => $this->priority,
            'permission'    => [
                'can_delete' => in_array('superAdmin', auth()->user()->roles->pluck('name')->toArray()),
                'action' => $this->actionPermission(),
//                'comment' => $this->commentAndCompletePermission(),
//                'complete' => $this->commentAndCompletePermission()
            ],
            'action_plan_status'    => $this->action_plan_status,
            'deadline_date'    => $this->deadline_date,
            'show_deadline_date'    => $this->show_deadline_date,
//            'show_completed_at'    => $this->show_completed_at,
//            'show_created_at'    => $this->show_created_at,
//            'show_updated_at'    => $this->show_updated_at,
//            'show_rejected_at'    => $this->show_rejected_at,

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
//    private function usersPivotDate ($users) {
//        $UserCustomFormat = UserCustomFormat() . ' - H:i';
//        foreach ($users as $user) {
//            $user->pivot->show_created_at = changeDateFormat($user->pivot->created_at, $UserCustomFormat);
//            $user->pivot->show_updated_at = changeDateFormat($user->pivot->updated_at, $UserCustomFormat);
//        }
//        return $users;
//    }


}
