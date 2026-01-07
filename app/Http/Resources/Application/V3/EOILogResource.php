<?php

namespace App\Http\Resources\Application\V3;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class EOILogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function with($request): array
    {
        return [
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request): array
    {
        return [
            'id' => (int)$this->id,
            'eoi_id' => (int)$this->eoi_id,
            'operator_id' => (int)$this->operator_id,
            'operator' => !empty($this->operator) ? new UserSummeryResource($this->operator) : null,
            'last_update' => (string) $this->show_last_update,
            'eoi_file' => (string) $this->eoi_file_url,
            'eoi_point_file' => (string) $this->eoi_point_file_url,
        ];
    }
}
