<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemValueResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @param \Illuminate\Http\Request $request
	 *
	 * @return array
	 */
	public function toArray($request)
	{
		if (!empty($this->value)) {
			return [
				'value' => $this->value,
				'status' => $this->status,
				'note' => $this->note,
			];
		}
	}
}