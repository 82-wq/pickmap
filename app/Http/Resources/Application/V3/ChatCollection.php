<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ChatCollection extends ResourceCollection
{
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
			$data = $this->collection->map(function ($item) use ($request)
			{
				return [
					'id'         => $item->id,
					'type'       => $item->type,
					'content'    => $item->full_content,
					'is_support' => (boolean)$item->is_support,
					'is_read'    => (boolean)$item->is_read,
					'created_at' => !empty($item->created_at) ? changeDateFormat($item->created_at, 'Y-m-d H:i a') : NULL,
				];
			});
		}
		return [
			'data' => $data,
		];
	}
}
