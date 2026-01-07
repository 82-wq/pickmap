<?php

namespace App\Http\Resources\Application\V3;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserMediaResource extends JsonResource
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
        $start_date = Carbon::now();
        $end_date = !empty($this->created_at) ? Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->addDays(10) : Carbon::now();
        $deadline_for_submission = $start_date->diffInDays($end_date, false);
        return [
            'id'                      => $this->id,
            'mediaable_id'            => $this->mediaable_id,
            'full_name'               => $this->document->full_name . (!empty($this->apply_id) ? ' ' . $this->mediaable->full_name : ''),
            'need_confirm_by_user'    => HandleBooleanForResource($this->document->need_confirm_by_user),
            'mimes'                   => strtolower($this->document->mimes),
            'type'                    => $this->document->type,
            'max_size'                => $this->document->max_size,
            'file_url'                => $this->file_url,
            'description'             => $this->document->description,
            'status'                  => $this->status,
            'reject_note'             => $this->reject_note,
            'reject_note_summery'     => !empty($this->reject_note) ? shortText(preg_replace("/\r|\n/", " ",strip_tags($this->reject_note)),70) : null,
            'user_note'               => $this->user_note,
            'deadline_for_submission' => $deadline_for_submission,
            'created_at'              => changeDateFormat($this->created_at, 'Y-m-d'),
            'updated_at'              => changeDateFormat($this->updated_at, 'Y-m-d'),
        ];
    }
}
