<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupStructureResource extends JsonResource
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
        $result['structure_label_id'] = $this->structure_label_id;
        $result['full_name'] = $this->lang == 'en' ? $mission->en_name : $mission->name;
        $result['full_description'] = $this->lang == 'en' ? $mission->en_description : $mission->description;
        $result['children_count'] = !empty($this->children_count) ? $this->children_count : 0;
        $result['children_client_count'] = !empty($this->children_client_count) ? $this->children_client_count : 0;
        $result['children_admin_count'] = !empty($this->children_admin_count) ? $this->children_admin_count : 0;
        $result['children_client'] = !empty($this->childrenClient) ? new GroupStructureCollection($this->childrenClient) : [];
        $result['children_admin'] = !empty($this->childrenAdmin) ? new GroupStructureCollection($this->childrenAdmin) : [];
        return $result;
    }
}
