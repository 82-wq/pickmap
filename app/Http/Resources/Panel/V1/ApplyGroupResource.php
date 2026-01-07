<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplyGroupResource extends JsonResource
{
    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }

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
        $result['group_id'] = $this->id;
        $result['full_label'] = $this->lang == 'en' ? $this->en_name : $this->name;
        $result['abbreviation'] = $this->abbreviation;
        $result['image_url'] = $this->image_url;
        $result['status'] = $this->pivot->status;
        $result['reject_note'] = $this->pivot->reject_note;
        return $result;
    }
}

