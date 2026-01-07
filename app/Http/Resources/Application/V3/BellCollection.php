<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class BellCollection extends ResourceCollection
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

        $data = [];
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                return [
                    'id'          => $item->id,
                    'visa_name'   => !empty($item->visa) ? $item->visa->just_name : "",
                    'full_title'  => $item->full_title,
                    'full_text'   => mb_substr(strip_tags(html_entity_decode($item->full_text)), 0, 100),
                    'type'        => $item->type,
                    'is_read'     => (boolean)$item->is_read,
                    'created_age' => date_ago($item->show_date, $this->lang),
                    'created_at'  => changeDateFormat($item->created_at, 'Y-m-d H:i a'),
                ];
            });
        }
        return [
            'data' => $data,
        ];
    }
}
