<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Panel\V1\CertificateMediaResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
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
            'visas' => !empty($this->visas) ? $this->visas : [],
            'user_id' => $this->user_id,
            'title' => $this->title,
            'start_date' => $this->start_date,
            'show_start_date' => $this->show_start_date,
            'end_date' => $this->end_date,
            'show_end_date' => $this->show_end_date,
            'company_name' => $this->company_name,
            'link' => $this->link,
            'description' => $this->description,
            'communication' => $this->communication,
            'communication_translate' => __($this->communication),
            'reject_note' => $this->reject_note,
            'status' => $this->status,
            'medias' => UserMediaResource::collection($this->whenLoaded('userMedias')),
//            'medias' => CertificateMediaResource::collection($this->certificateMedias),
        ];
    }
}
