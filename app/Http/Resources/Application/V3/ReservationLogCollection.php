<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ReservationLogCollection extends ResourceCollection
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
					'id'          => $item->id,
					'description' => $item->description,
					'date_used'   => changeDateFormat($item->date_used, 'Y-m-d'),
					'amount'      => $item->amount,
					'created_at'  => changeDateFormat($item->created_at, 'Y-m-d'),
					'updated_at'  => changeDateFormat($item->updated_at, 'Y-m-d'),
				];
			});
		}
		return $data;
	}
}
