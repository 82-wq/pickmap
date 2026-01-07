<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class StructureCollection extends ResourceCollection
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
                if (!empty($item->form)) {
                    $form = $item->form;
                    $amount = $item->amount;

                    // make form object
                    $result['id'] = $item->id;
                    $result['type'] = $form->type;
                    $result['full_lable'] = $this->lang == 'en' ? $form->en_lable : $form->lable;
                    $result['form_field_json'] = $form->form_field_json;
                    $result['value'] = !empty($amount) ? $amount->value : null;
                    $result['status'] = !empty($amount) ? $amount->status : null;
                    $result['note'] = !empty($amount) ? $amount->note : null;
                    $result['created_at'] = !empty($amount) ? $amount->created_at : null;
                }
                elseif (!empty($item->mission)) {
                    $mission = $item->mission;

                    $result['id'] = $item->id;
                    $result['full_name'] = $this->lang == 'en' ? $mission->en_name : $mission->name;
                    $result['full_description'] = $this->lang == 'en' ? $mission->en_description : $mission->description;
                    $result['link'] = $mission->link;
                    if (!empty($item->children[0])) {
                        $children = new StructureCollection($item->children);
                        if (!empty($item->children[0]['form_id'])){
                            $result['forms'] = $children;
                        }else{
                            $result['children'] = $children;
                        }
                    }
                }
                return $result;
            });
        }
        return $data;
    }
}
