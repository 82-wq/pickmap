<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LanguageCertificateResource extends JsonResource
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
            'id'                     => $this->id,
            'type'                   => LanguageCertificateConstant::getCertificate($this->type),
            'state'                  => $this->getState(),
            'exam_reference_number'  => $this->exam_reference_number,
            'overall'                => $this->overall,
            'reading'                => $this->reading,
            'writing'                => $this->writing,
            'listening'              => $this->listening,
            'speaking'               => $this->speaking,
            'status'                 => $this->status,
            'reject_note'            => $this->reject_note,
            'get_certificate_at'     => $this->show_get_certificate_at,
            'get_certificate_at_jalali'     => date_to_jdate($this->get_certificate_at,false),
            'certificate_expired_at' => $this->show_certificate_expired_at,
            'certificate_expired_at_jalali' => date_to_jdate($this->certificate_expired_at,false),
            'medias'                 => UserMediaResource::collection($this->userMedias),
            'mediasArchive'                 => UserMediaArchiveResource::collection($this->userMediasArchive)
        ];
    }


}
