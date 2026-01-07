<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplyLineupResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return array
	 */
	public function toArray($request)
	{
		return [
			'id' => $this->id,
            'name' => !empty($this->lineup) ? $this->lineup->full_name : null,
            'date' => changeDateFormat($this->date, 'Y-m-d'),
		];
	}
}
