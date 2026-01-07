<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class GroupFormCollection extends ResourceCollection
{
    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }

    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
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
        $data = NULL;
        $result = [];
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                $form = $this->checkForm($item);
                $formInfo = $item->form;
                $result['structure_id'] = $item->id;
                $result['full_label'] = $this->lang == 'en' ? $formInfo->en_label : $formInfo->label;
                $result['type'] = $formInfo->type;
                $result['options_json'] = $formInfo->options_json;
                $result['form_field_json'] = $formInfo->form_field_json;
                return $result;
            });
        }
        return $data;
    }

    public function checkForm($forms = []){
        $collection = collect($forms)->pluck('form')->whereNotIn('type',['html']);
        $form_object_count = $collection->count();
        $form_is_done = $collection->where('type','done')->count();
        return ['form_object_count'=>$form_object_count,'form_is_done'=>$form_is_done];
    }
}
