<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class MissionOrFormCollection extends ResourceCollection
{
    public $lang;
    public $structure_type;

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


                    $amountValue = Null;
                    $amountStatus = Null;
                    $amountNote = Null;
                    $amountCreatedAt = Null;

                    if (!empty($amount)) {
                        $errorNote = !empty($amount->error) ? $amount->error->full_name : '';

                        // Amount Value
                        if ($form->type == 'file') {
                            $amountValue = url('/') . '/' . $amount->value;
                        } else if ($form->type == "checkbox"){
                            $amountValue = $amount->value??0;
                        } else {
                            $amountValue = $amount->value;
                        }

                        // Amount Value
                        $amountStatus = $amount->status;

                        // Amount Note
                        if (!empty($errorNote)){
                            $amountNote = $errorNote;
                        }else{
                            $amountNote = $amount->note;
                        }


                        // Amount Created At
                        $amountCreatedAt = changeDateFormat($amount->created_at, 'Y-m-d H:i a');
                    }

                    if ($form->type == 'html'){
                        $full_content =  preg_replace(['~ src="(?!http)\K/?~','~ href="(?!http)\K/?~'], "https://visapickmap.com/", $form->full_content);
                    }else{
                        $full_content = $form->full_content;
                    }

                    $result['id'] = $item->id;
                    $result['type'] = $form->type;
                    $result['full_label'] = $form->full_label;
                    $result['full_content'] = $full_content;
                    $result['options'] = $form->options_json;
                    $result['form_field_json'] = $form->form_field_json;
                    $result['value'] = $amountValue;
                    $result['status'] = $amountStatus;
                    $result['error'] = $amountNote;
                    $result['created_at'] = $amountCreatedAt;
                }
                elseif (!empty($item->mission)) {
                    $mission = $item->mission;

                    $result['id'] = $item->id;
                    $result['full_name'] = $this->lang == 'en' ? $mission->en_name : $mission->name;
                }
                if (!empty($item->childrenClient[0])) {
                    $children = (new MissionOrFormCollection($item->childrenClient))->LangInfo($request->lang);
                    if (!empty($item->childrenClient[0]['form_id'])) {
                        $collect = collect($item->childrenClient)->pluck('amount');
                        $collectWhere = $collect->whereNotIn('type', 'html')->filter()->values();
                        $allItems = $collectWhere->count();
                        $notAccepted = $collectWhere->where('status', 'notAccepted')->count();
                        $waiting = $collectWhere->where('status', 'waiting')->count();
                        $accepted = $collectWhere->where('status', 'accepted')->count();
                        if ($notAccepted) {
                            $status = 'notAccepted';
                        }
                        elseif ($waiting) {
                            $status = 'waiting';
                        }
                        elseif ($allItems > 0 && $accepted == $allItems) {
                            $status = 'accepted';
                        }
                        else {
                            $status = 'notSend';
                        }
                        $result['show_badge'] = $notAccepted;
                        $result['status'] = $status;
                        $result['forms'] = $collectWhere;
                    }
                    else {
                        $collect = collect(data_get($item->childrenClient, '*.childrenClient'))->collapse()->pluck('amount');
                        $result['show_badge'] = $collect->where('status', 'notAccepted')->count();
                    }
                }
                return $result;
            });
        }
        return $data;
    }
    // 'product' => new ProductResource($item->product),
}
