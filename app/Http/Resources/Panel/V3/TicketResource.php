<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\TicketConstant;
use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\TicketAssign;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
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
        $current_operator = TicketAssign::query()->where(['to_user_id'=>auth()->user()->id,'ticket_id'=>$this->id])->first();
        return [
            'id'                       => $this->id,
            'user_id'                  => $this->user_id,
            'apply_id'                  => $this->apply_id,
            'user'                     => !empty($this->user) ? new UserSimpleResource($this->user) : NULL,
            'apply'                    => !empty($this->apply) ? new ApplyResource($this->apply) : NULL,
            'subject'                  => $this->subject,
            'short_subject'            => shortText($this->subject,35),
            'department'               => $this->department,
            'department_translate'     => __($this->department),
            'priority'                 => $this->priority,
            'priority_translate'       => __($this->priority),
            'ticket_number'            => $this->ticket_number,
            'status'                   => $this->status,
            'status_translate'         => $this->generateStatusTranslation($this->status),
            'client_can_send_file'     => $this->client_can_send_file,
            'current_operator'         => !empty($current_operator) ? [
                'is_pin' => $current_operator->is_pin,
                'is_archive' => $current_operator->is_archive,
                'is_notif_avalible' => $current_operator->is_notif_avalible,
            ] : null,
            'created_at'               => $this->show_created_at,
            'created_at_jalali'        => date_to_jdate($this->show_created_at,true,'Y/m/d'),
            'created_at_time_jalali'   => date_to_jdate($this->created_at,true,'H:i'),
            'updated_at'               => $this->show_updated_at,
            'updated_at_jalali'   => date_to_jdate($this->show_updated_at,true,'Y/m/d H:i:s'),
            'updated_at_time_jalali'   => date_to_jdate($this->updated_at,true,'H:i'),

            'messagesUnReadForClient' => !empty($this->messagesUnReadForClient) ? $this->messagesUnReadForClient->count() : 0,
        ];
    }

    private function generateStatusTranslation($status){
        if($status == TicketConstant::Status_Waiting){
            return 'در انتظار پاسخ ویزاپیک';
        }else if($status == TicketConstant::Status_Answered){
            return 'در انتظار پاسخ کلاینت';
        }else if($status == TicketConstant::Status_Closed){
            return 'بسته شد';
        }else{
            return $status;
        }
    }
}
