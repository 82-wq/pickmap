<?php

namespace App\Http\Requests\Api\Application\V3\Structure;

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
			'item_id' => 'required|exists:structures,id',
			'file'    => "required|file|mimes:pdf,docx|max:2120",
		];
	}

}
