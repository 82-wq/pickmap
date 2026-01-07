<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplyGroupMissionCollection extends ResourceCollection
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

                    $collect = collect(data_get($item->childrenClient, '*.childrenClient'))->collapse()->whereNotIn('form.type',['html']);
                    $result['all_step_badge'] = $collect->count();
                    $result['sending_count_badge'] = $collect->count() - $collect->whereNull('amount')->count();
                    $result['waiting_count_badge'] = $collect->pluck('amount')->where('status', 'waiting')->count();

                }
                return $result;
            });
        }
        return $data;
    }
    // 'product' => new ProductResource($item->product),
}
