<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ReservationSessionCollection extends ResourceCollection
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
					'id'             => $item->id,
					'title'          => $item->title,
					'participate'    => $item->participate,
					'participate_fa'    => $item->participate == 1 ? 'شرکت کردم' : ( $item->participate == -1 ? 'شرکت نکردم' : 'نامشخص'),
				];
			});
		}
		return $data;
	}
}
