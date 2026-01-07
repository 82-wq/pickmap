<?php

namespace App\Http\Requests\Api\Panel\V1\GroupMission;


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
			'structure_id' => 'required|exists:structures,id',
			'position' => 'required',
        ];
    }
}