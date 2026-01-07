<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;
use \App\Traits\MakeActiveButtonTrait;

class TemplateResource extends JsonResource
{
    use MakeActiveButtonTrait;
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
            'id'    => $this->id,
            'title' => $this->title,
            'template_file'  => $this->template_file_url,
        ];
    }
}
