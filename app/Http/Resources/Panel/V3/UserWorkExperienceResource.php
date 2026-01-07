<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\WorkExperienceConstant;
use Illuminate\Http\Resources\Json\JsonResource;

class UserWorkExperienceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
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
            'visa'                   => !empty($this->visa)?new VisaSummeryResource($this->visa):null,
            'code'                   => $this->code,
            'code_description'       => $this->code_description,
            'used_for'               => $this->convertUsedForList($this->used_for),
            'company'                => $this->company,
            'has_insurance'          => HandleBooleanForResource($this->has_insurance),
            'country'                => !empty($this->country)?new CountrySummeryResource($this->country):null,
            'state'                  => !empty($this->state)?new StateSummeryResource($this->state):null,
            'city'                   => !empty($this->city)?new CitySummeryResource($this->city):null,
            'address'                => $this->address,
            'from_date'              => $this->show_from_date,
            'from_date_jalali'       => date_to_jdate($this->from_date,false),
            'to_date'                => $this->show_to_date,
            'to_date_jalali'         => date_to_jdate($this->to_date,false),
            'is_until_now'           => HandleBooleanForResource($this->is_until_now),
            'description'            => $this->description,
            'type'                   => $this->type,
            'type_translation'       => __($this->type),
            'type_list'       => $this->generateTypeList(),
            'hours'                  => $this->hours,
            'status'                 => $this->status,
            'reject_note'            => $this->reject_note,
            'user_draft'             => $this->user_draft,
            'user_draft_status'      => $this->user_draft_status,
            'user_draft_reject_note' => $this->user_draft_reject_note,
//            'templates'              => TemplateResource::collection($this->templates),
            'medias'                 => !empty($this->userMedias) ? UserMediaResource::collection($this->userMedias) : null,
            'mediasArchive'          => !empty($this->userMediasArchive) ? UserMediaArchiveResource::collection($this->userMediasArchive) : null,
        ];
    }

    private function generateTypeList() : array
    {
        $arr = [];
        if (!empty(WorkExperienceConstant::TYPES)) {
            foreach (WorkExperienceConstant::TYPES as $item) {
                $arr[] = ['value' => $item, 'label' => __($item)];
            }
        }
        return $arr;
    }

    private function convertUsedForList($usedFor) : array
    {
        $usedForList = array_filter(explode(',',$usedFor));
        return array_map(function ($item){
            return WorkExperienceConstant::createUsedForItem($item);
        },$usedForList);
    }
}
