<?php

namespace App\Http\Resources\Application\V3;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkExperienceResource extends JsonResource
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
            'title'                  => $this->title,
            'company'                => $this->company,
            'visa'                   => !empty($this->visa)?$this->visa->name:null,
            'code'                   => $this->code,
            'code_description'       => $this->code_description,
            'has_insurance'          => HandleBooleanForResource($this->has_insurance),
            'country'                => new CountryResource($this->country),
            'state'                  => new StateResource($this->state),
            'city'                   => new CityResource($this->city),
            'address'                => $this->address,
            'from_date'              => $this->convertDates($this->from_date),
            'to_date'                => $this->convertDates($this->to_date),
            'is_until_now'           => HandleBooleanForResource($this->is_until_now),
            'description'            => $this->description,
            'type'                   => $this->type,
            'hours'                  => $this->hours,
            'status'                 => $this->status,
            'reject_note'            => $this->reject_note,
            'user_draft'             => $this->user_draft,
            'user_draft_status'      => $this->user_draft_status,
            'user_draft_reject_note' => $this->user_draft_reject_note,
            'medias'                 => UserMediaResource::collection($this->whenLoaded('userMedias')),
            'templates'              => TemplateResource::collection($this->whenLoaded('templates')),
        ];
    }

    private function convertDates($date)
    {
        if (empty($date))
            return null;
        return (new Carbon($date, 'Asia/Tehran'))->format("Y-m-d");
    }
}
