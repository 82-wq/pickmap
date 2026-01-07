<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\UserMediaConstant;
use Illuminate\Http\Resources\Json\JsonResource;

class UserMediaResource extends JsonResource
{

    public function with($request)
    {
        return [
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        $noteHistory = $this->descriptions()->latest()->get();
        $rejectNote = $noteHistory->count() > 0 ? $noteHistory->first()->description : '';
        return [
            'id' => $this->id,
            'document_id' => $this->document_id,
            'en_name' => $this->document->en_name,
            'full_name' => $this->document->full_name,
            'need_confirm_by_user' => $this->document->need_confirm_by_user,
            'mimes' => $this->document->mimes,
            'max_size' => $this->document->max_size,
            'type' => $this->document->type,
            'file_url' => $this->file_url,
            'description' => $this->document->description,
            'status' => $this->status,
            'status_list' => $this->generateStatusList(),
            'status_translation' => __($this->status),
            'reject_note' => $rejectNote,
            'reject_note_short' => shortText($rejectNote, 55),
            'note_history' => $noteHistory,
            'created_at' => changeDateFormat($this->created_at, 'Y/m/d'),
            'updated_at' => changeDateFormat($this->updated_at, 'Y/m/d'),
            'created_at_jalali' => $this->created_at ? date_to_jdate($this->created_at, false) : '',
            'updated_at_jalali' => $this->updated_at ? date_to_jdate($this->updated_at, false) : '',
        ];
    }


    private function generateStatusList()
    {
        $arr = [];
        if (!empty(UserMediaConstant::STATUSES)) {
            foreach (UserMediaConstant::STATUSES as $STATUSES) {
                $arr[] = ['value' => $STATUSES, 'label' => __($STATUSES)];
            }
        }
        return $arr;
    }
}
