<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ItemCollection extends ResourceCollection
{

    public $visa_id;
    public $user_id;
    public $apply_id;
    public $for;

    public function ApplyInfo($apply, $for)
    {
        $this->apply_id = $apply->id;
        $this->user_id = $apply->user_id;
        $this->visa_id = $apply->visa_id;
        $this->for = $for;
        return $this;
    }

    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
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
        $data = NULL;
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                $itemValue = !empty($item->userItem) ? new ItemValueResource($item->userItem) : NULL;
                return [
                    'id'          => $item->id,
                    'apply_id'    => $this->apply_id,
                    'user_id'     => $this->user_id,
                    'visa_id'     => $this->visa_id,
                    'for_step'    => $this->for,
                    'name'        => $item->name,
                    'type'        => $item->type,
                    'description' => $item->description,
                    'link'        => $item->link,
                    'more_info'   => (boolean)$item->more_info,
                    'enums'       => $item->enum,
                    'item_value'  => $itemValue,
                ];
            });
        }
        return [
            'data' => $data,
        ];
    }
    // 'product' => new ProductResource($item->product),
}
