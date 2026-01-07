<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplyLinupCollection extends ResourceCollection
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
					'id'   => $item->id,
					'name' => !empty($item->lineup) ? $item->lineup->full_name : null,
					'date' => changeDateFormat($item->date, 'Y-m-d'),
				];
			});
		}
		return $data;
	}
}
