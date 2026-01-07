<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplySummeryLabelCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
     *
     * @return array
     */

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
        ];

    }
}
