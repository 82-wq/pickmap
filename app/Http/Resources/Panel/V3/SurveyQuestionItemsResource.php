<?php

namespace App\Http\Resources\Panel\V3;

use App\Constants\TicketConstant;
use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\TicketAssign;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyQuestionItemsResource extends JsonResource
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
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'item_label' => (string) $this->item_label,
            'item_value' => $this->item_value,
        ];
    }
}
