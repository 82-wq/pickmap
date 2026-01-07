<?php

namespace App\Http\Requests\Api\Application\V3\Advisor;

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
			'visa_id' => 'required|exists:visas,id',
			'title'    => 'required|string|max:255',
			'text'    => 'required|string|max:2000',
		];
	}
}