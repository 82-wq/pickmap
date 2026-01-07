<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LanguageCertificateResource extends JsonResource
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
        return [
            'id' => $this->id,
            'type' => $this->type,
            'type_label' => strtoupper($this->type),
            'type_list' => $this->generateTypeList(),

            'lang_certificate_active_status' => $this->langStatusActive(),

            'exam_reference_number' => $this->exam_reference_number,

            'overall' => $this->overall,
            'reading' => $this->reading,
            'writing' => $this->writing,
            'listening' => $this->listening,
            'speaking' => $this->speaking,

            'status' => $this->status,
            'status_translation' => __($this->status),
            'status_list' => $this->generateStatusList(),

            'reject_note' => $this->reject_note,
            'get_certificate_at' => $this->show_get_certificate_at,
            'get_certificate_at_jalali' => date_to_jdate($this->get_certificate_at, true,'Y/m/d'),
            'certificate_expired_at' => $this->show_certificate_expired_at,
            'certificate_expired_at_jalali' => date_to_jdate($this->certificate_expired_at, true,'Y/m/d'),

            'medias' => UserMediaResource::collection($this->userMedias),
            'mediasArchive' => UserMediaArchiveResource::collection($this->userMediasArchive)
        ];
    }
    private function generateTypeList()
    {
        $arr = [];
        if (!empty(LanguageCertificateConstant::CERTIFICATES)) {
            foreach (LanguageCertificateConstant::CERTIFICATES as $item) {
                $arr[] = ['value' => $item, 'label' => __($item)];
            }
        }
        return $arr;
    }

    private function generateStatusList()
    {
        $arr = [];
        if (!empty(LanguageCertificateConstant::STATUES)) {
            foreach (LanguageCertificateConstant::STATUES as $item) {
                $arr[] = ['value' => $item, 'label' => __($item)];
            }
        }
        return $arr;
    }




}
