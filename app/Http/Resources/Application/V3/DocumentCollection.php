<?php

namespace App\Http\Resources\Application\V3;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DocumentCollection extends ResourceCollection
{

    public $lang;
    public $all      = 0;
    public $notSend  = 0;
    public $pendding = 0;
    public $accept   = 0;
    public $reject   = 0;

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
                if (!empty($item->media)) {
                    $media = $item->media;
                    $this->all++;
                    switch ($media->status) {
                        case 'notsend';
                            $this->notSend++;
                            break;
                        case 'pendding';
                            $this->pendding++;
                            break;
                        case 'accept';
                            $this->accept++;
                            break;
                        case 'reject';
                            $this->reject++;
                            break;
                    }
                    $start_date = Carbon::now();
                    $end_date = !empty($media->created_at) ? Carbon::createFromFormat('Y-m-d H:i:s', $media->created_at)->addDays(10) : Carbon::now();
                    $deadline_for_submission = $start_date->diffInDays($end_date, false);
                    return [
                        'id'                      => $media->id,
                        'full_name'               => $item->full_name,
                        'need_confirm_by_user'    => $item->need_confirm_by_user,
                        'type'                    => $item->type,
                        'mimes'                   => $item->mimes,
                        'max_size'                => $item->max_size,
                        'status'                  => $media->status,
                        'note'                    => $media->note,
                        'url'                     => $media->url,
                        'deadline_for_submission' => $deadline_for_submission,
                        'created_at'              => changeDateFormat($media->created_at, 'Y-m-d'),
                        'updated_at'              => changeDateFormat($media->updated_at, 'Y-m-d'),
                    ];
                }
            })->filter()->all();
        }
        return [
            'folder_count' => [
                "all"     => $this->all,
                "notSend" => $this->notSend,
                "pending" => $this->pendding,
                "accept"  => $this->accept,
                "reject"  => $this->reject,
            ],
            'data'         => $data
        ];
    }

}
