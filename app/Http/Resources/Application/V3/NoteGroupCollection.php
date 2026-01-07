<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class NoteGroupCollection extends ResourceCollection
{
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
                return [
                    'id'              => $item->id,
                    'visa_id'         => $item->visa->id,
                    'visa_image'      => $item->visa->image_url,
                    'visa_name'       => $item->visa->just_name,
                    'visa_short_name' => $item->visa->short_name,
                    'notes_count'     => $item->notes_count,
                    'status'          => $item->status,
                    'notes_count_seen'=> $item->notes_count_seen,
                ];
            });
        }
        return [
            'data' => $data,
        ];
    }
}
