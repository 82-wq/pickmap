<?php

namespace App\Http\Resources\Panel\V1;

use App\Http\Resources\Application\V2\MissionOrFormCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AdminJobGroupCollection extends ResourceCollection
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
                $children = (new AdminJobStructureCollection($item->structureClients))->LangInfo($request->lang);
                $result['group_id'] = $item->id;
                $result['full_label'] = $this->lang == 'en' ? $item->en_name : $item->name;
                $result['abbreviation'] = $item->abbreviation;
                $result['position'] = $item->position;
                $result['image_url'] = $item->image_url;
                $result['status'] = $item->pivot->status;
                $result['structure'] = $children;

                return $result;
            });
        }
        return $data;
    }

}
