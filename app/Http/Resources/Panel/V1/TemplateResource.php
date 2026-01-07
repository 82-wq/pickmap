<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class TemplateResource extends JsonResource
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
            'id'            => $this->id,
            'title'         => $this->title,
            'template_file' => $this->template_file_url,
            'tags'          => $this->tags,
            'category'      =>  !empty($this->category) ? TemplateCategoryResource::make($this->category) : null,
            'templateCategory'      =>  !empty($this->templateCategory) ? TemplateCategoryResource::make($this->templateCategory) : null,
        ];
    }
}
