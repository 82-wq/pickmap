<?php

namespace App\Http\Requests\Api\Application\V3\Item;


use App\Http\Requests\BaseRequest;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class ListRequest extends BaseRequest
{
    public function rules()
    {
        return [
			'visa_id' => 'required|exists:visas,id',
			'parent_id' => 'required',
        ];
    }
}