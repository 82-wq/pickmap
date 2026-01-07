<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupMoreInfoStructureResource extends JsonResource
{
    public $lang;
    public $userList;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }

    public function UserList($userList)
    {
        $this->userList = $userList;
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
        $calculateForm = $this->checkForm($this->children);
        $mission = $this->mission;
        $result['structure_id'] = $this->id;
        $result['mission_id'] = $mission->id;
        $result['full_name'] = $this->lang == 'en' ? $mission->en_name : $mission->name;
        $result['full_description'] = $this->lang == 'en' ? $mission->en_description : $mission->description;
        $result['form_is_done'] = (boolean)$calculateForm['form_is_done'];
        $result['form_object_count'] = $calculateForm['form_object_count'];
        $result['user_count'] = count($this->userList);
        $result['user_list'] = new GroupMoreInfoUserCollection($this->userList);
        return $result;
    }

    public function checkForm($forms = []){
        $collection = collect($forms)->pluck('form')->whereNotIn('type',['html']);
        $form_object_count = $collection->count();
        $form_is_done = $collection->where('type','done')->count();
        return ['form_object_count'=>$form_object_count,'form_is_done'=>$form_is_done];
    }
}
