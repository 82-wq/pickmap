<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class MissionResource extends JsonResource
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
        $result['id'] = $this->id;
        $result['full_name'] = $this->lang == 'en' ? $this->en_name : $this->name;
        $result['full_description'] = $this->lang == 'en' ? $this->en_description : $this->description;
        return $result;
    }
}
