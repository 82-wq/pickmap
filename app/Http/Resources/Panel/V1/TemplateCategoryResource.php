<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class TemplateCategoryResource extends JsonResource
{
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
            'id'        => $this->id,
            'title'     => $this->title,
            'visa'      => !empty($this->visa) ? $this->visa : null,
            'templates' => TemplateResource::collection($this->whenLoaded('templates'))
        ];
    }
}
