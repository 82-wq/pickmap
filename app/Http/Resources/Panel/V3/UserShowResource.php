<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class UserShowResource extends JsonResource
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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'en_first_name' => $this->en_first_name,
            'en_last_name' => $this->en_last_name,
            'email' => $this->email,
            'avatar_url' => $this->avatar_url,
            'gender' => $this->gender,
            'full_name' => $this->full_name,
            'residence_status' => $this->residence_status,
            'updated_at' => $this->show_updated_at,

            'father' => !empty($this->father) ? new UserSummeryResource($this->father) : null,
            'mother' => !empty($this->mother) ? new UserSummeryResource($this->mother) : null,
            'partner' => !empty($this->partner) ? new UserSummeryResource($this->partner) : null,
            'children' => !empty($this->children) ? UserSummeryResource::collection($this->children) : null,
            'siblings' => !empty($this->siblings) ? UserSummeryResource::collection($this->siblings) : null,
            'applies' => !empty($this->applies) ? ApplySummeryResource::collection($this->applies) : null,
        ];
    }
}
