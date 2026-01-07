<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Models\Label;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CompassResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {

        return [
            'id' => (int)$this->id,
            'user_id' => $this->user_id,
            'visa_id' => $this->visa_id,
            'title' => $this->title,
            'content' => $this->content,
            //'file' => $this->file,
            'file_link' => $this->file_link,
            'cover' => $this->cover,
            'cover_url' => $this->cover_url,
            'url' => $this->url,
            'sort' => $this->sort,
            'type' => $this->type,
            'type_translation' => __($this->type),

            'created_at' => $this->show_created_at,
            'created_at_jalali' => $this->show_created_at_jalali,

            'updated_at' => $this->show_updated_at,
            'updated_at_jalali' => $this->show_updated_at_jalali,
        ];
    }

}
