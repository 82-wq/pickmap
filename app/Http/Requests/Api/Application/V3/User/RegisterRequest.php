<?php

namespace App\Http\Requests\Api\Application\V3\User;


use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class RegisterRequest extends BaseRequest
{
    public function authorize()
    {
        return true; // Allow any user to make this request
    }

    public function rules()
    {
        return [
			'first_name' => 'required|string|max:75',
            'country_code' =>  'required|string|max:5',
            'mobile' =>  'required|numeric',
            'email'    => 'required|string|email|min:5|max:75|exists:users,email',
            'password' => 'required|string|min:6|max:50',
            'sms_verification_code' => 'required|numeric|min:111111|max:999999'
        ];
    }
}
