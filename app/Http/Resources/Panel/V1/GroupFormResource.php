<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupFormResource extends JsonResource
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
        $mission = $this->mission;
        $result['structure_id'] = $this->id;
        $result['mission_id'] = $mission->id;
        $result['full_name'] = $this->lang == 'en' ? $mission->en_name : $mission->name;
        $result['full_description'] = $this->lang == 'en' ? $mission->en_description : $mission->description;
        $result['automatic_confirmation'] = (boolean) $this->automatic_confirmation;
        $result['forms_count'] = !empty($this->children_count) ? $this->children_count : 0;
        $result['forms'] = !empty($this->children) ? new GroupFormCollection($this->children) : [];
        return $result;
    }
}
