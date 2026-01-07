<?php

namespace App\Http\Requests\Api\Application\V3\User;


use App\Constants\CountryConstant;
use App\Constants\EducationConstant;
use App\Constants\UserConstant;
use App\Http\Requests\BaseRequest;
use App\Rules\NationalCode;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class UserAvatarRequest extends BaseRequest
{

    protected function prepareForValidation()
    {

    }


    public function rules()
    {
        return [
            'user_id'                    => 'nullable|exists:users,id',
            'avatar'                     => 'nullable|file|mimes:jpg,jpeg,png',
        ];
    }
}
