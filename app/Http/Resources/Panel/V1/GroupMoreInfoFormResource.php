<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupMoreInfoFormResource extends JsonResource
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
        $formInfo = $this->form;
        $result['structure_id'] = $this->id;
        $result['full_label'] = $this->lang == 'en' ? $formInfo->en_label : $formInfo->label;
        $result['type'] = $formInfo->type;
        $result['options_json'] = $formInfo->options_json;
        $result['form_field_json'] = $formInfo->form_field_json;
        $result['user_count'] = count($this->userList);
        $result['user_list'] = new GroupMoreInfoUserCollection($this->userList);
        return $result;
    }
}
