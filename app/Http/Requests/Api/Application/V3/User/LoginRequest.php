<?php

namespace App\Http\Requests\Api\Application\V3\User;


use App\Http\Requests\BaseRequest;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class LoginRequest extends BaseRequest
{
    public function rules()
    {
        return [
			'email' => 'required|string|email|exists:users,email|max:191',
			'password' => 'required|string',
        ];
    }
}