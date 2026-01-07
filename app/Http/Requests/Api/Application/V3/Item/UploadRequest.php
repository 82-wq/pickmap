<?php

namespace App\Http\Requests\Api\Application\V3\Item;

use App\Http\Requests\BaseRequest;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class UploadRequest extends BaseRequest
{
	public function rules()
	{
		return [
			'item_id' => 'required|exists:items,id',
			'file'    => "required|file|mimes:pdf|max:2120",
		];
	}

}