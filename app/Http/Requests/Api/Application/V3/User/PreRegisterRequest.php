<?php

namespace App\Http\Requests\Api\Application\V3\User;


use App\Constants\UserConstant;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class PreRegisterRequest extends BaseRequest
{
    public function rules()
    {
        return [
			'first_name' => 'required|string|max:75',
			'last_name' => 'required|string|max:75',
			'country_code' =>  'required|string|max:5',
			'mobile' =>  'required|numeric',
            'email'    => 'required|string|email|min:3|max:75',
            'password' => 'required|string|min:6|max:50'
        ];
    }
}
