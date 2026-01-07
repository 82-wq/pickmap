<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class DocumentCategoryCollection extends ResourceCollection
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
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                $documents = collect(new DocumentCollection($item->documents));
                if (!empty($documents['data'][0])){
                    return [
                        'id'           => $item->id,
                        'full_name'    => $item->full_name,
                        'folder_count' => $documents['folder_count'],
                        'documents' => $documents['data'],
                    ];
                }
            })->filter()->all();
        }
        return $data;
    }
}
