<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoryWithUserMediaCollection extends ResourceCollection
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
        if (!empty($this->collection)) {
            $data = $this->collection->map(function ($item, $key) use ($request) {
                $userMedia = UserMediaResource::collection($item);
                $category_name = $item->first()->document->category->full_name;
                $all = $userMedia->count();
                $notSend = $userMedia->whereNull('status')->count();
                $pending = $userMedia->where('status', 'pending')->count();
                $accept = $userMedia->where('status', 'accepted')->count();
                $reject = $userMedia->where('status', 'rejected')->count();
                return [
                    'id'           => $key,
                    'full_name'    => $category_name,
                    'folder_count' => [
                        "all"     => $all,
                        "notSend" => $notSend,
                        "pending" => $pending,
                        "accept"  => $accept,
                        "reject"  => $reject,
                    ],
                    'medias'   => $userMedia,
                ];

            })->filter()->all();
        }
        return $data;
    }
}
