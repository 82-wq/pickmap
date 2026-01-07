<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class AdvisorCollection extends ResourceCollection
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
					'title'      => mb_substr(strip_tags($item->title), 0, 35),
					'text'       => $item->text,
					'created_at' => changeDateFormat($item->created_at,'Y-m-d H:i a'),
					'updated_at' => changeDateFormat($item->updated_at,'Y-m-d H:i a'),
				];
			});
		}
		return [
			'data' => $data,
		];
	}
}
