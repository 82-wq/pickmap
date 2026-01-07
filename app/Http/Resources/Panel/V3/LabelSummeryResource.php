<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class LabelSummeryResource extends JsonResource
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
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'visa_id' => (int) $this->visa_id,
            'name' => (string) $this->name,
            'en_name' => (string) $this->en_name,
            'full_name' => (string) $this->full_name,
            'bg_color' => (string) $this->bg_color,
            'text_color' => (string) $this->text_color,
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : null,
        ];
    }


}
