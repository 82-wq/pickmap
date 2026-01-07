<?php

namespace App\Http\Resources\Panel\V1;

use App\Http\Resources\Application\V2\MissionOrFormCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplyGroupCollection extends ResourceCollection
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
                $structures =  collect(data_get(collect(data_get($item->structures, '*.childrenClient'))->collapse(), '*.childrenClient'))->collapse()->pluck('amount');
                $result['group_id'] = $item->id;
                $result['full_label'] = $this->lang == 'en' ? $item->en_name : $item->name;
                $result['abbreviation'] = $item->abbreviation;
                $result['image_url'] = $item->image_url;
                $result['status'] = $item->pivot->status;
                $result['reject_note'] = $item->pivot->reject_note;
                $result['show_badge'] = $structures->where('status', 'waiting')->count();
                return $result;
            });
        }
        return $data;
    }

}
