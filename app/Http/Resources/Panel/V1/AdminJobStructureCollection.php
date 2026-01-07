<?php

namespace App\Http\Resources\Panel\V1;

use App\Http\Resources\Application\V2\MissionOrFormCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AdminJobStructureCollection extends ResourceCollection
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
                $children = (new AdminJobMissionCollection($item->childrenAdmin))->LangInfo($request->lang);
                $mission = $item->mission;
                $result['structure_id'] = $item->id;
                $result['full_name'] = $this->lang == 'en' ? $mission->en_name : $mission->name;
                $result['position'] = $item->position;
                $result['admin_step'] = $children;
                return $result;
            });
        }
        return $data;
    }
}
