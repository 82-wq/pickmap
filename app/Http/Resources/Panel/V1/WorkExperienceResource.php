<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\WorkExperienceConstant;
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
            'visa_id'                => $this->visa_id,
            'visa'                   => !empty($this->visa)?$this->visa:null,
            'code'                   => $this->code,
            'code_description'       => $this->code_description,
            'used_for'               => $this->convertUsedForList($this->used_for),
            'company'                => $this->company,
            'has_insurance'          => HandleBooleanForResource($this->has_insurance),
            'country'                => new CountryResource($this->country),
            'state'                  => new StateResource($this->state),
            'city'                   => new CityResource($this->city),
            'address'                => $this->address,
            'from_date'              => $this->show_from_date,
            'from_date_jalali'       => date_to_jdate($this->from_date,false),
            'to_date'                => $this->show_to_date,
            'to_date_jalali'         => date_to_jdate($this->to_date,false),
            'is_until_now'           => HandleBooleanForResource($this->is_until_now),
            'description'            => $this->description,
            'type'                   => $this->type,
            'hours'                  => $this->hours,
            'status'                 => $this->status,
            'reject_note'            => $this->reject_note,
            'user_draft'             => $this->user_draft,
            'user_draft_status'      => $this->user_draft_status,
            'user_draft_reject_note' => $this->user_draft_reject_note,
            'templates'              => TemplateResource::collection($this->templates),
            'medias'                 => UserMediaResource::collection($this->userMedias),
            'mediasArchive'          => UserMediaArchiveResource::collection($this->userMediasArchive)
        ];
    }


    private function convertUsedForList($usedFor) : array
    {
        $usedForList = array_filter(explode(',',$usedFor));
        return array_map(function ($item){
            return WorkExperienceConstant::createUsedForItem($item);
        },$usedForList);
    }
}
