<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LanguageCertificateSimpleResource extends JsonResource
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
            'id'                      => $this->id,
            'type'                    => $this->type,
            'state'                   => $this->getState(),
            'full_type'               => $this->full_type,
            'overall'                 => $this->overall,
            'status'                  => $this->status,
            'show_get_certificate_at' => $this->show_get_certificate_at,
            'certificate_expired_at'  => $this->show_certificate_expired_at,
        ];
    }


}