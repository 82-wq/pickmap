<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplyGroupStructureCollection extends ResourceCollection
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
                if (!empty($item->mission)) {
                    $mission = $item->mission;


                    $result['id'] = $item->id;
                    $result['full_name'] = $this->lang == 'en' ? $mission->en_name : $mission->name;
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
                        $result['show_badge'] = $waiting;
                        $result['status'] = $status;
                    }
                }
                $result['item'] = $item;
                return $result;
            });
        }
        return $data;
    }
    // 'product' => new ProductResource($item->product),
}
