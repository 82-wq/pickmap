<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class TicketReplyResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $item = $this->resource;
        return [
            'creator_type' => $item->creator_type,
            'is_seen_admin' => $item->is_seen_admin,
            'is_seen_client' => $item->is_seen_client,
            'body' => $item->body,
            'priority' => $item->priority,
            'attachment' => $item->attachment,
            'created_at' => $item->created_at,
        ];

    }
}
