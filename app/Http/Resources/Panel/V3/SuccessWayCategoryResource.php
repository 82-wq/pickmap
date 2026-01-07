<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class SuccessWayCategoryResource extends JsonResource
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
            'parent_id' => (int) $this->parent_id,
            'parent' => !empty($this->parent) ? SuccessWayCategoryResource::make($this->parent): null,
//            'children' => !empty($this->children) ? SuccessWayCategoryResource::collection($this->children): null,
            'name' => $this->name,
            'type' => $this->type,
            'type_translation' => __($this->type),
        ];
    }
}
