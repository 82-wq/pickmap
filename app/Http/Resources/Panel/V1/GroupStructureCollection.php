<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class GroupStructureCollection extends ResourceCollection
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
                $form = $this->checkForm($item->children);
                $mission = $item->mission;
                $result['structure_id'] = $item->id;
                $result['full_name'] = $this->lang == 'en' ? $mission->en_name : $mission->name;
                $result['position'] = $item->position;
                $result['form_is_done'] = (boolean)$form['form_is_done'];
                $result['form_object_count'] = $form['form_object_count'];
                $result['automatic_confirmation'] = (boolean)$item->automatic_confirmation;
                $result['expert'] = new ExpertResource($item->expert);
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
