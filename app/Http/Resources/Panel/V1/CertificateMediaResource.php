<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificateMediaResource extends JsonResource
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
//        $noteHistory = $this->descriptions()->latest()->get();
//        $rejectNote = $noteHistory->count() > 0 ? $noteHistory->first()->description : '';
        return [
            'id' => $this->id,
            'certificate_id' => $this->certificate_id,
            'title' => $this->title,
            'file_url'             => $this->file_url,
            'status'               => $this->status,
            'reject_note'          => $this->reject_note,
//            'note_history'         => $noteHistory,
            'created_at'           => changeDateFormat($this->created_at, 'Y/m/d'),
            'updated_at'           =>  changeDateFormat($this->updated_at, 'Y/m/d'),
            'created_at_jalali'    => $this->created_at? date_to_jdate($this->created_at,false) : '',
            'updated_at_jalali'    => $this->updated_at? date_to_jdate($this->updated_at,false) : '',
        ];
    }


    private function convertUsedForList($usedFor): array
    {
        $usedForList = array_filter(explode(',', $usedFor));
        return array_map(function ($item) {
            return WorkExperienceConstant::createUsedForItem($item);
        }, $usedForList);
    }
}
