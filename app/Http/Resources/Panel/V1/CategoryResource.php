<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
            'id'         => $this->id,
            'name'       => $this->full_name,
            'model_name' => $this->model_name,
            'documents'  => DocumentResource::collection($this->whenLoaded('documents'))
        ];
    }
}
