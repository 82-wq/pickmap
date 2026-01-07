<?php

namespace App\Http\Requests\Api\Application\V3\Item;

use App\Http\Requests\BaseRequest;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class StoreRequest extends BaseRequest
{
	public function rules()
	{
		return [
			'*.item_id' => 'required|exists:items,id',
			'*.value'    => 'required|string|max:200',
		];
	}
}