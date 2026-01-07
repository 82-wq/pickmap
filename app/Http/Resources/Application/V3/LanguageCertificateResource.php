<?php

namespace App\Http\Resources\Application\V3;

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
            'overall'                => $this->overall,
            'reading'                => $this->reading,
            'writing'                => $this->writing,
            'listening'              => $this->listening,
            'speaking'               => $this->speaking,
            'get_certificate_at'     => $this->convertDates($this->get_certificate_at),
            'certificate_expired_at' => $this->convertDates($this->certificate_expired_at),
            'status'                 => $this->status,
            'reject_note'            => $this->reject_note,
            'medias'                 => UserMediaResource::collection($this->whenLoaded('userMedias')),
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date))->format("Y-m-d");
    }
}
