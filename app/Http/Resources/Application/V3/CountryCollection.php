<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class CountryCollection extends ResourceCollection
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
                    'country_code' => !empty($item->phone) ? $item->phone : null,
                    $this->mergeWhen($this->withChild, [
                        'states' => (new StateCollection($item->states))->withChild($this->withChild),
                    ]),
                ];
            });
        }
        return $data;
    }
}
