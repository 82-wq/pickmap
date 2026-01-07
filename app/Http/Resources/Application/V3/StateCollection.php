<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class StateCollection extends ResourceCollection
{

    public $lang;
    public $withChild = true;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }

    public function withChild($withChild)
    {
        $this->withChild = $withChild;
        return $this;
    }


    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
     *
     * @return \Illuminate\Support\Collection
     */

    public function toArray($request)
    {
        $data = NULL;
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                return [
                    'id'        => $item->id,
                    'full_name' => $item->name,
                    $this->mergeWhen($this->withChild, [
                        'cities' => (new CityCollection($item->cities)),
                    ]),
                ];
            });
        }
        return $data;
    }
}
