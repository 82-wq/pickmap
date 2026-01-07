<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class MissionCollection extends ResourceCollection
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
                $result['id'] = $item->id;
                $result['full_name'] = $this->lang == 'en' ? $item->en_name : $item->name;
                return $result;
            });
        }
        return $data;
    }
}
